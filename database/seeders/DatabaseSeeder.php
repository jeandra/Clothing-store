<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Toko',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $sizes = ['S', 'M', 'L', 'XL'];
        $colors = ['Hitam', 'Putih', 'Navy', 'Abu'];
        $names = [
            'Kaos Oversize Basic', 'Kemeja Linen Relaxed', 'Hoodie Fleece Daily',
            'Crewneck Cotton', 'Kemeja Oxford Slim', 'Jaket Bomber Ringan',
            'Kaos Graphic Archive', 'Celana Chino Straight', 'Celana Kargo Utility',
            'Cardigan Rajut Soft', 'Polo Shirt Pique', 'Tunik Linen Airy',
            'Denim Jacket Classic', 'Kaos Striped Retro', 'Shirt Dress Minimal',
            'Jogger Pants Comfort', 'Overshirt Flannel', 'Tank Top Ribbed',
            'Blazer Relaxed Fit', 'Skirt Pleated Midi',
        ];

        $images = ProductImageSeeder::MAP;

        foreach ($names as $index => $name) {
            $price = 89000 + ($index * 15000);

            $product = Product::create([
                'name' => $name,
                'slug' => Str::slug($name).'-'.($index + 1),
                'description' => "Bahan nyaman untuk pemakaian harian. Potongan unisex dengan jahitan rapi dan warna netral yang mudah dipadukan.",
                'category' => $index % 2 === 0 ? 'Atasan' : 'Bawahan',
                'image_path' => $images[$name] ?? null,
                'price' => $price,
                'is_active' => true,
            ]);

            foreach (array_slice($sizes, 0, 3) as $sizeIndex => $size) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'color' => $colors[($index + $sizeIndex) % count($colors)],
                    'stock' => 5 + (($index + $sizeIndex) % 10),
                    'price' => $price,
                    'is_active' => true,
                ]);
            }
        }
    }
}
