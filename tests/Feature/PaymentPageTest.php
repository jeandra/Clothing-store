<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentPageTest extends TestCase
{
    use RefreshDatabase;

    private function orderFor(User $user, string $paymentStatus = 'pending', ?string $expiresAt = null): Order
    {
        $product = Product::create([
            'name' => 'Kaos Dasar',
            'slug' => 'kaos-'.uniqid(),
            'price' => 100000,
            'is_active' => true,
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Hitam',
            'stock' => 4,
            'price' => 100000,
        ]);
        $order = Order::create([
            'user_id' => $user->id,
            'number' => 'INV-'.uniqid(),
            'status' => $paymentStatus === 'paid' ? 'processing' : 'pending_payment',
            'payment_status' => $paymentStatus,
            'subtotal' => 100000,
            'shipping_fee' => 15000,
            'total_amount' => 115000,
            'recipient_name' => 'Budi',
            'phone' => '08123',
            'address' => 'Jl. Contoh',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40123',
            'expires_at' => $expiresAt ? now()->parse($expiresAt) : now()->addMinutes(30),
            'stock_released_at' => $paymentStatus === 'paid' ? null : ($paymentStatus === 'expired' ? now() : null),
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'variant_label' => 'M / Hitam',
            'unit_price' => 100000,
            'quantity' => 1,
            'line_total' => 100000,
        ]);
        $order->payments()->create([
            'attempt_no' => 1,
            'gateway' => 'midtrans',
            'gateway_order_id' => $order->number.'-1',
            'amount' => 115000,
            'status' => $paymentStatus,
            'expires_at' => $order->expires_at,
        ]);

        return $order;
    }

    public function test_paid_order_shows_confirmation_and_hides_sandbox_button(): void
    {
        $user = User::factory()->create();
        $order = $this->orderFor($user, 'paid');

        $this->actingAs($user)->get("/orders/{$order->id}/payment")
            ->assertOk()
            ->assertSee('Pembayaran diterima')
            ->assertSee('data-testid="payment-paid"', false)
            ->assertDontSee('Buka pembayaran sandbox')
            ->assertDontSee('data-testid="payment-auto-refresh"', false);
    }

    public function test_pending_order_shows_waiting_state_with_auto_refresh(): void
    {
        $user = User::factory()->create();
        $order = $this->orderFor($user, 'pending');

        $this->actingAs($user)->get("/orders/{$order->id}/payment")
            ->assertOk()
            ->assertSee('Menunggu pembayaran')
            ->assertSee('data-testid="payment-auto-refresh"', false);
    }

    public function test_expired_pending_order_is_closed_and_stock_released_on_view(): void
    {
        $user = User::factory()->create();
        $order = $this->orderFor($user, 'pending', now()->subMinute()->toDateTimeString());
        $variant = $order->items->first()->productVariant;

        $this->actingAs($user)->get("/orders/{$order->id}/payment")
            ->assertOk()
            ->assertSee('Pembayaran kedaluwarsa')
            ->assertSee('Coba bayar lagi');

        $order->refresh();
        $this->assertSame('expired', $order->payment_status);
        $this->assertSame('expired', $order->status);
        $this->assertSame(5, $variant->fresh()->stock);
    }

    public function test_pending_order_is_marked_paid_when_midtrans_status_says_settlement(): void
    {
        config(['store.midtrans.server_key' => 'server-key-test']);

        $user = User::factory()->create();
        $order = $this->orderFor($user, 'pending');
        $order->latestPayment->update(['payload' => ['token' => 'tok-123']]);

        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions/tok-123/status' => Http::response([
                'order_id' => $order->number.'-1',
                'gross_amount' => '115000.00',
                'transaction_status' => 'settlement',
                'status_code' => '200',
            ]),
        ]);

        $this->actingAs($user)->get("/orders/{$order->id}/payment")
            ->assertOk()
            ->assertSee('Pembayaran diterima')
            ->assertSee('data-testid="payment-paid"', false)
            ->assertDontSee('data-testid="payment-auto-refresh"', false);

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->status);
        $this->assertNotNull($order->latestPayment->paid_at);
    }

    public function test_other_user_cannot_view_payment_page(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $order = $this->orderFor($owner, 'paid');

        $this->actingAs($stranger)->get("/orders/{$order->id}/payment")->assertForbidden();
    }
}
