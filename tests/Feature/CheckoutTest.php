<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function variantWithStock(int $stock = 5): ProductVariant
    {
        $product = Product::create([
            'name' => 'Kaos Dasar',
            'slug' => 'kaos-dasar-'.uniqid(),
            'price' => 100000,
            'is_active' => true,
        ]);

        return ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Hitam',
            'stock' => $stock,
            'price' => 100000,
        ]);
    }

    private function address(): array
    {
        return [
            'recipient_name' => 'Budi',
            'phone' => '08123456789',
            'address' => 'Jl. Contoh No. 1',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40123',
            'notes' => 'Titip di pos',
        ];
    }

    public function test_guest_cannot_open_checkout(): void
    {
        $this->get('/checkout')->assertRedirect('/login');
    }

    public function test_checkout_creates_order_snapshot_and_reduces_stock(): void
    {
        $user = User::factory()->create();
        $variant = $this->variantWithStock(5);

        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $response = $this->actingAs($user)->post('/checkout', $this->address());

        $order = $user->orders()->firstOrFail();
        $response->assertRedirect(route('payments.show', $order));

        $this->assertSame(200000, $order->subtotal);
        $this->assertSame(15000, $order->shipping_fee);
        $this->assertSame(215000, $order->total_amount);
        $this->assertSame('pending_payment', $order->status);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame(3, $variant->fresh()->stock);
        $this->assertSame('Kaos Dasar', $order->items()->first()->product_name);
        $this->assertSame(100000, $order->items()->first()->unit_price);
        $this->assertDatabaseCount('cart_items', 0);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'amount' => 215000,
            'status' => 'pending',
        ]);
    }

    public function test_checkout_rejects_non_numeric_phone(): void
    {
        $user = User::factory()->create();
        $variant = $this->variantWithStock(5);

        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->post('/checkout', [
            ...$this->address(),
            'phone' => '0812abc',
        ])->assertSessionHasErrors('phone');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_rejects_when_stock_is_not_enough(): void
    {
        $user = User::factory()->create();
        $variant = $this->variantWithStock(1);

        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);
        $variant->update(['stock' => 0]);

        $this->actingAs($user)->post('/checkout', $this->address())
            ->assertSessionHasErrors('stock');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(0, $variant->fresh()->stock);
    }

    public function test_only_one_of_two_users_can_buy_the_last_item(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $variant = $this->variantWithStock(1);

        foreach ([$first, $second] as $user) {
            $this->actingAs($user)->post('/cart', [
                'product_variant_id' => $variant->id,
                'quantity' => 1,
            ]);
        }

        $this->actingAs($first)->post('/checkout', $this->address())
            ->assertRedirect();

        $this->actingAs($second)->post('/checkout', $this->address())
            ->assertSessionHasErrors('stock');

        $this->assertSame(0, $variant->fresh()->stock);
        $this->assertSame(1, $first->orders()->count());
        $this->assertSame(0, $second->orders()->count());
    }
}
