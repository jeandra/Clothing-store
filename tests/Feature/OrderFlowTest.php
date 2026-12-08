<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\OrderStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private function orderFor(User $user, string $status = 'processing'): Order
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
            'payment_status' => $status === 'pending_payment' ? 'pending' : 'paid',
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
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'variant_label' => 'M / Hitam',
            'unit_price' => 100000,
            'quantity' => 1,
            'line_total' => 100000,
        ]);

        return $order;
    }

    public function test_user_sees_only_own_orders(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = $this->orderFor($owner);

        $this->actingAs($owner)->get('/orders')->assertOk()->assertSee($order->number);
        $this->actingAs($owner)->get("/orders/{$order->id}")->assertOk()->assertSee($order->number);

        $this->actingAs($other)->get('/orders')->assertOk()->assertDontSee($order->number);
        $this->actingAs($other)->get("/orders/{$order->id}")->assertForbidden();
    }

    public function test_shipping_requires_paid_order_and_tracking_number(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->orderFor(User::factory()->create(), 'processing');

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/ship", [
            'courier' => 'JNE',
        ])->assertSessionHasErrors('tracking_number');

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/ship", [
            'courier' => 'JNE',
            'tracking_number' => 'JNE12345',
        ])->assertRedirect();

        $order->refresh();
        $this->assertSame('shipped', $order->status);
        $this->assertDatabaseHas('shipments', [
            'order_id' => $order->id,
            'tracking_number' => 'JNE12345',
        ]);
    }

    public function test_pending_payment_order_cannot_be_shipped(): void
    {
        $order = $this->orderFor(User::factory()->create(), 'pending_payment');

        $this->expectException(ValidationException::class);

        app(OrderStatusService::class)->ship($order, 'JNE', 'JNE999');
    }

    public function test_admin_can_complete_shipped_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->orderFor(User::factory()->create(), 'processing');
        app(OrderStatusService::class)->ship($order, 'JNE', 'JNE12345');

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/complete")->assertRedirect();

        $this->assertSame('completed', $order->fresh()->status);
    }
}
