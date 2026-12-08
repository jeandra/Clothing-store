<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['store.midtrans.server_key' => 'server-key-test']);
    }

    private function makeOrder(int $quantity = 1, int $stock = 5): Order
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Kaos Dasar',
            'slug' => 'kaos-dasar-'.uniqid(),
            'price' => 100000,
            'is_active' => true,
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Hitam',
            'stock' => $stock,
            'price' => 100000,
        ]);

        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => $quantity,
        ]);
        $this->actingAs($user)->post('/checkout', [
            'recipient_name' => 'Budi',
            'phone' => '08123456789',
            'address' => 'Jl. Contoh',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40123',
        ]);

        return $user->orders()->firstOrFail();
    }

    private function payload(Order $order, string $status = 'settlement', ?int $amount = null): array
    {
        $payment = $order->latestPayment;
        $gross = (string) ($amount ?? $payment->amount);
        $statusCode = $status === 'pending' ? '201' : '200';

        return [
            'order_id' => $payment->gateway_order_id,
            'transaction_id' => 'trx-'.$order->number,
            'transaction_status' => $status,
            'status_code' => $statusCode,
            'gross_amount' => $gross,
            'signature_key' => hash('sha512', $payment->gateway_order_id.$statusCode.$gross.'server-key-test'),
        ];
    }

    public function test_valid_settlement_marks_order_paid_without_releasing_stock(): void
    {
        $order = $this->makeOrder(quantity: 2, stock: 5);

        $this->postJson('/webhooks/midtrans', $this->payload($order, 'settlement'))
            ->assertOk();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->status);
        $this->assertSame('paid', $order->latestPayment->status);
        $this->assertNotNull($order->latestPayment->paid_at);
        $this->assertSame(3, $order->items->first()->productVariant->stock);
        $this->assertDatabaseCount('webhook_events', 1);
        $this->assertNull($order->stock_released_at);
    }

    public function test_duplicate_webhook_is_idempotent(): void
    {
        $order = $this->makeOrder();
        $payload = $this->payload($order, 'settlement');

        $this->postJson('/webhooks/midtrans', $payload)->assertOk();
        $this->postJson('/webhooks/midtrans', $payload)->assertOk();

        $this->assertDatabaseCount('webhook_events', 1);
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame('processing', $order->fresh()->status);
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $order = $this->makeOrder();
        $payload = $this->payload($order, 'settlement');
        $payload['signature_key'] = str_repeat('a', 128);

        $this->postJson('/webhooks/midtrans', $payload)->assertStatus(422);

        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->assertDatabaseCount('webhook_events', 0);
    }

    public function test_signature_uses_signature_secret_key_when_configured(): void
    {
        config(['store.midtrans.signature_secret_key' => 'signature-secret-test']);

        $order = $this->makeOrder();
        $payload = $this->payload($order, 'settlement');

        $this->postJson('/webhooks/midtrans', $payload)->assertStatus(422);
        $this->assertSame('pending', $order->fresh()->payment_status);

        $payload['signature_key'] = hash(
            'sha512',
            $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'signature-secret-test'
        );

        $this->postJson('/webhooks/midtrans', $payload)->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_wrong_amount_is_rejected(): void
    {
        $order = $this->makeOrder();

        $this->postJson('/webhooks/midtrans', $this->payload($order, 'settlement', 1))
            ->assertStatus(422);

        $this->assertSame('pending', $order->fresh()->payment_status);
        $this->assertDatabaseCount('webhook_events', 1);
    }

    public function test_expired_webhook_releases_stock_only_once(): void
    {
        $order = $this->makeOrder(quantity: 2, stock: 5);
        $this->assertSame(3, $order->items->first()->productVariant->stock);

        $payload = $this->payload($order, 'expire');
        $this->postJson('/webhooks/midtrans', $payload)->assertOk();
        $this->postJson('/webhooks/midtrans', $payload)->assertOk();

        $order->refresh();
        $this->assertSame('expired', $order->payment_status);
        $this->assertSame('expired', $order->status);
        $this->assertNotNull($order->stock_released_at);
        $this->assertSame(5, $order->items->first()->productVariant->fresh()->stock);
        $this->assertDatabaseCount('webhook_events', 1);
    }

    public function test_late_settlement_after_expiry_reserves_stock_again(): void
    {
        $order = $this->makeOrder(quantity: 1, stock: 2);

        $this->postJson('/webhooks/midtrans', $this->payload($order, 'expire'))->assertOk();
        $this->assertSame(2, $order->items->first()->productVariant->fresh()->stock);

        $this->postJson('/webhooks/midtrans', $this->payload($order, 'settlement'))->assertOk();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->status);
        $this->assertSame(1, $order->items->first()->productVariant->fresh()->stock);
    }

    public function test_expiry_command_closes_pending_order_and_releases_stock(): void
    {
        $order = $this->makeOrder(quantity: 2, stock: 5);
        $order->update(['expires_at' => now()->subMinute()]);

        $this->artisan('orders:expire-pending')->assertSuccessful();

        $order->refresh();
        $this->assertSame('expired', $order->payment_status);
        $this->assertSame('expired', $order->status);
        $this->assertSame(5, $order->items->first()->productVariant->fresh()->stock);
    }
}
