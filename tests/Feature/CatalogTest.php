<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_browse_active_products(): void
    {
        Product::create([
            'name' => 'Kaos Oversize',
            'slug' => 'kaos-oversize',
            'price' => 100000,
            'is_active' => true,
        ]);
        Product::create([
            'name' => 'Produk Arsip',
            'slug' => 'produk-arsip',
            'price' => 100000,
            'is_active' => false,
        ]);

        $response = $this->get('/products');

        $response->assertOk();
        $response->assertSee('Kaos Oversize');
        $response->assertDontSee('Produk Arsip');
    }

    public function test_catalog_can_filter_by_size_and_color(): void
    {
        $product = Product::create([
            'name' => 'Kemeja Linen',
            'slug' => 'kemeja-linen',
            'price' => 150000,
            'is_active' => true,
        ]);
        ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'XL',
            'color' => 'Navy',
            'stock' => 3,
            'price' => 150000,
        ]);
        $other = Product::create([
            'name' => 'Kaos Putih',
            'slug' => 'kaos-putih',
            'price' => 90000,
            'is_active' => true,
        ]);
        ProductVariant::create([
            'product_id' => $other->id,
            'size' => 'S',
            'color' => 'Putih',
            'stock' => 3,
            'price' => 90000,
        ]);

        $response = $this->get('/products?size=XL&color=Navy');

        $response->assertOk();
        $response->assertSee('Kemeja Linen');
        $response->assertDontSee('Kaos Putih');
    }

    public function test_guest_is_redirected_to_login_before_adding_to_cart(): void
    {
        $this->post('/cart', [
            'product_variant_id' => 1,
            'quantity' => 1,
        ])->assertRedirect('/login');
    }

    public function test_user_can_add_item_and_stock_limit_is_enforced(): void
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
            'stock' => 2,
            'price' => 100000,
        ]);

        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect('/cart');

        $this->assertDatabaseHas('cart_items', [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);

        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ])->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('cart_items', [
            'product_variant_id' => $variant->id,
            'quantity' => 2,
        ]);
    }

    public function test_user_can_update_and_remove_cart_item(): void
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
            'stock' => 5,
            'price' => 100000,
        ]);
        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->patch("/cart/{$variant->id}", ['quantity' => 3])
            ->assertRedirect('/cart');
        $this->assertDatabaseHas('cart_items', [
            'product_variant_id' => $variant->id,
            'quantity' => 3,
        ]);

        $this->actingAs($user)->delete("/cart/{$variant->id}")
            ->assertRedirect('/cart');
        $this->assertDatabaseMissing('cart_items', [
            'product_variant_id' => $variant->id,
        ]);
    }
}
