<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MvpFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_purchase_flow_from_register_to_completed(): void
    {
        config(['store.midtrans.server_key' => 'server-key-e2e']);

        $product = Product::create([
            'name' => 'Kaos E2E',
            'slug' => 'kaos-e2e',
            'price' => 120000,
            'is_active' => true,
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'L',
            'color' => 'Putih',
            'stock' => 4,
            'price' => 120000,
        ]);

        $this->post('/register', [
            'name' => 'Pembeli E2E',
            'email' => 'e2e@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertRedirect();

        $user = User::where('email', 'e2e@example.com')->firstOrFail();

        $this->get('/products')->assertOk()->assertSee('Kaos E2E');
        $this->get('/products/kaos-e2e')->assertOk()->assertSee('Kaos E2E');

        $this->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect('/cart');

        $this->get('/cart')->assertOk()->assertSee('Kaos E2E');
        $this->get('/checkout')->assertOk()->assertSee('Checkout');

        $this->post('/checkout', [
            'recipient_name' => 'Pembeli E2E',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka No. 10',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40123',
        ])->assertRedirect();

        $order = $user->orders()->firstOrFail();
        $this->assertSame(2, $variant->fresh()->stock);
        $this->get("/orders/{$order->id}/payment")->assertOk()->assertSee($order->number);

        $payment = $order->latestPayment;
        $payload = [
            'order_id' => $payment->gateway_order_id,
            'transaction_id' => 'trx-e2e',
            'transaction_status' => 'settlement',
            'status_code' => '200',
            'gross_amount' => (string) $payment->amount,
        ];
        $payload['signature_key'] = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].'server-key-e2e');

        $this->postJson('/webhooks/midtrans', $payload)->assertOk();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->status);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/ship", [
            'courier' => 'JNE',
            'tracking_number' => 'JNE-E2E-001',
        ])->assertRedirect();

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/complete")->assertRedirect();

        $order->refresh();
        $this->assertSame('completed', $order->status);
        $this->assertSame('JNE-E2E-001', $order->shipment->tracking_number);
        $this->assertSame(2, $variant->fresh()->stock);

        $this->actingAs($user)->get("/orders/{$order->id}")
            ->assertOk()
            ->assertSee('JNE-E2E-001');
    }
}
