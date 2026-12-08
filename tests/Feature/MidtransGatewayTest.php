<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\MidtransGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransGatewayTest extends TestCase
{
    use RefreshDatabase;

    private function orderFor(User $user, string $status = 'pending_payment'): Order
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
            'stock' => 5,
            'price' => 100000,
        ]);
        $order = Order::create([
            'user_id' => $user->id,
            'number' => 'INV-'.uniqid(),
            'status' => $status,
            'payment_status' => $status === 'pending_payment' ? 'pending' : 'expired',
            'subtotal' => 100000,
            'shipping_fee' => 15000,
            'total_amount' => 115000,
            'recipient_name' => 'Budi',
            'phone' => '08123',
            'address' => 'Jl. Contoh',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40123',
            'expires_at' => now()->addMinutes(30),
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
            'status' => 'pending',
            'expires_at' => $order->expires_at,
        ]);

        if ($status === 'expired') {
            $order->update(['stock_released_at' => now()]);
        }

        return $order;
    }

    public function test_snap_transaction_uses_exact_order_amount(): void
    {
        config([
            'store.midtrans.server_key' => 'server-key-test',
            'store.midtrans.snap_url' => 'https://sandbox.example/snap',
        ]);
        Http::fake([
            'sandbox.example/*' => Http::response([
                'token' => 'snap-token',
                'redirect_url' => 'https://sandbox.example/pay/snap-token',
            ], 201),
        ]);

        $order = $this->orderFor(User::factory()->create());
        $payment = $order->latestPayment;

        app(MidtransGateway::class)->createSnapTransaction($payment);

        $payment->refresh();
        $this->assertSame('snap-token', $payment->payload['token']);
        $this->assertSame('https://sandbox.example/pay/snap-token', $payment->payload['redirect_url']);

        Http::assertSent(function ($request) use ($order) {
            return $request->url() === 'https://sandbox.example/snap'
                && $request['transaction_details']['order_id'] === $order->number.'-1'
                && $request['transaction_details']['gross_amount'] === 115000;
        });
    }

    public function test_snap_transaction_sends_notification_override_when_configured(): void
    {
        config([
            'store.midtrans.server_key' => 'server-key-test',
            'store.midtrans.snap_url' => 'https://sandbox.example/snap',
            'store.midtrans.notification_url' => 'https://tunnel.example/webhooks/midtrans',
        ]);
        Http::fake([
            'sandbox.example/*' => Http::response(['token' => 'snap-token'], 201),
        ]);

        app(MidtransGateway::class)->createSnapTransaction(
            $this->orderFor(User::factory()->create())->latestPayment
        );

        Http::assertSent(fn ($request) => $request->hasHeader(
            'X-Override-Notification',
            'https://tunnel.example/webhooks/midtrans'
        ));
    }

    public function test_snap_transaction_omits_notification_override_when_not_configured(): void
    {
        config([
            'store.midtrans.server_key' => 'server-key-test',
            'store.midtrans.snap_url' => 'https://sandbox.example/snap',
            'store.midtrans.notification_url' => null,
        ]);
        Http::fake([
            'sandbox.example/*' => Http::response(['token' => 'snap-token'], 201),
        ]);

        app(MidtransGateway::class)->createSnapTransaction(
            $this->orderFor(User::factory()->create())->latestPayment
        );

        Http::assertSent(fn ($request) => ! $request->hasHeader('X-Override-Notification'));
    }

    public function test_snap_transaction_returns_buyer_to_payment_page_after_finish(): void
    {
        config([
            'store.midtrans.server_key' => 'server-key-test',
            'store.midtrans.snap_url' => 'https://sandbox.example/snap',
        ]);
        Http::fake([
            'sandbox.example/*' => Http::response(['token' => 'snap-token'], 201),
        ]);

        $order = $this->orderFor(User::factory()->create());

        app(MidtransGateway::class)->createSnapTransaction($order->latestPayment);

        Http::assertSent(fn ($request) => ($request['callbacks']['finish'] ?? null) === route('payments.show', $order)
            && ($request['callbacks']['unfinish'] ?? null) === route('payments.show', $order)
            && ($request['callbacks']['error'] ?? null) === route('payments.show', $order));
    }

    public function test_expired_order_can_retry_with_new_payment_attempt(): void
    {
        $user = User::factory()->create();
        $order = $this->orderFor($user, 'expired');
        $variant = $order->items->first()->productVariant;

        $this->actingAs($user)->post("/orders/{$order->id}/payments/retry")
            ->assertRedirect(route('payments.show', $order));

        $order->refresh();
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('pending_payment', $order->status);
        $this->assertSame(2, $order->payments()->count());
        $this->assertSame($order->number.'-2', $order->latestPayment->gateway_order_id);
        $this->assertSame(4, $variant->fresh()->stock);
    }

    public function test_pending_order_cannot_retry_payment(): void
    {
        $user = User::factory()->create();
        $order = $this->orderFor($user);

        $this->actingAs($user)->post("/orders/{$order->id}/payments/retry")
            ->assertForbidden();
    }
}
