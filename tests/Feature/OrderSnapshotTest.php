<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderSnapshotTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_item_keeps_price_when_product_price_changes(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Kaos Dasar',
            'slug' => 'kaos-dasar',
            'price' => 100000,
            'is_active' => true,
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Hitam',
            'stock' => 10,
            'price' => 100000,
            'is_active' => true,
        ]);
        $order = Order::create([
            'user_id' => $user->id,
            'number' => 'INV-001',
            'status' => 'pending_payment',
            'payment_status' => 'pending',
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
        $item = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'product_name' => $product->name,
            'variant_label' => 'M / Hitam',
            'unit_price' => 100000,
            'quantity' => 1,
            'line_total' => 100000,
        ]);

        $product->update(['price' => 200000]);
        $variant->update(['price' => 200000]);

        $this->assertSame(100000, $item->fresh()->unit_price);
    }
}
