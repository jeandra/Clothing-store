<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_open_admin_panel(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get('/admin/products')->assertForbidden();
    }

    public function test_admin_can_create_product_with_variants(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Kemeja Linen',
            'description' => 'Bahan linen',
            'category' => 'Atasan',
            'price' => 150000,
            'is_active' => 1,
            'variants' => [
                ['size' => 'M', 'color' => 'Navy', 'stock' => 4, 'price' => 150000],
                ['size' => 'L', 'color' => 'Navy', 'stock' => 2, 'price' => 155000],
            ],
        ])->assertRedirect('/admin/products');

        $this->assertDatabaseHas('products', ['name' => 'Kemeja Linen']);
        $this->assertDatabaseHas('product_variants', ['size' => 'L', 'color' => 'Navy', 'stock' => 2]);
    }

    public function test_admin_can_update_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::create([
            'name' => 'Kemeja',
            'slug' => 'kemeja',
            'price' => 100000,
            'is_active' => true,
        ]);
        $variant = $product->variants()->create([
            'size' => 'M',
            'color' => 'Hitam',
            'stock' => 3,
            'price' => 100000,
        ]);

        $this->actingAs($admin)->patch("/admin/variants/{$variant->id}", [
            'stock' => 9,
            'price' => 110000,
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertSame(9, $variant->fresh()->stock);
    }
}
