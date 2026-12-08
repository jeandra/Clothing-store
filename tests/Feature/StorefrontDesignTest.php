<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontDesignTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_editorial_hero_and_featured_product(): void
    {
        $product = Product::create([
            'name' => 'Hoodie Sunset',
            'slug' => 'hoodie-sunset',
            'price' => 289000,
            'image_path' => 'images/store/product-hoodie.jpg',
            'is_active' => true,
        ]);
        $product->variants()->create([
            'size' => 'M',
            'color' => 'Oranye',
            'stock' => 4,
            'price' => 289000,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Potongan tegas')
            ->assertSee('Hoodie Sunset')
            ->assertSee('images/store/hero-orange', false)
            ->assertSee('data-testid="hero-panel"', false);
    }

    public function test_catalog_uses_editorial_grid_and_image_fallback(): void
    {
        Product::create(['name' => 'Tanpa Foto', 'slug' => 'tanpa-foto', 'price' => 99000, 'is_active' => true]);

        $this->get('/products')
            ->assertOk()
            ->assertSee('Semua produk')
            ->assertSee('data-testid="catalog-grid"', false)
            ->assertSee('data-testid="image-placeholder"', false);
    }

    public function test_product_detail_uses_glass_panel_and_variant_pills(): void
    {
        $product = Product::create([
            'name' => 'Kemeja Linen',
            'slug' => 'kemeja-linen',
            'price' => 150000,
            'is_active' => true,
        ]);
        $product->variants()->create([
            'size' => 'L',
            'color' => 'Navy',
            'stock' => 3,
            'price' => 150000,
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/products/kemeja-linen')
            ->assertOk()
            ->assertSee('data-testid="product-panel"', false)
            ->assertSee('L / Navy')
            ->assertSee('Tambah ke keranjang');
    }

    public function test_transaction_pages_use_editorial_panels(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Kaos Panel',
            'slug' => 'kaos-panel',
            'price' => 100000,
            'is_active' => true,
        ]);
        $variant = $product->variants()->create([
            'size' => 'M',
            'color' => 'Hitam',
            'stock' => 5,
            'price' => 100000,
        ]);

        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->get('/cart')
            ->assertOk()
            ->assertSee('data-testid="cart-summary"', false);

        $this->actingAs($user)->get('/checkout')
            ->assertOk()
            ->assertSee('Checkout')
            ->assertSee('data-testid="checkout-summary"', false);

        $this->actingAs($user)->post('/checkout', [
            'recipient_name' => 'Budi',
            'phone' => '08123456789',
            'address' => 'Jl. Contoh',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40123',
        ]);

        $order = $user->orders()->firstOrFail();

        $this->actingAs($user)->get("/orders/{$order->id}/payment")
            ->assertOk()
            ->assertSee('data-testid="payment-card"', false);
    }

    public function test_checkout_page_renders_address_autocomplete(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Kaos Autocomplete',
            'slug' => 'kaos-autocomplete',
            'price' => 100000,
            'is_active' => true,
        ]);
        $variant = $product->variants()->create([
            'size' => 'M',
            'color' => 'Hitam',
            'stock' => 5,
            'price' => 100000,
        ]);

        $this->actingAs($user)->post('/cart', [
            'product_variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        $this->actingAs($user)->get('/checkout')
            ->assertOk()
            ->assertSee('data-testid="address-input"', false);
    }

    public function test_auth_and_orders_use_store_shell(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('data-testid="auth-card"', false)
            ->assertSee('ARIA');

        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'number' => 'INV-UI-1',
            'status' => 'processing',
            'payment_status' => 'paid',
            'subtotal' => 100000,
            'shipping_fee' => 15000,
            'total_amount' => 115000,
            'recipient_name' => 'Budi',
            'phone' => '08123456789',
            'address' => 'Jl. Contoh',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'postal_code' => '40123',
        ]);

        $this->actingAs($user)->get("/orders/{$order->id}")
            ->assertOk()
            ->assertSee('data-testid="order-status"', false)
            ->assertSee('INV-UI-1');
    }
}
