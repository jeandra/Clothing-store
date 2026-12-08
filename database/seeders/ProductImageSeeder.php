<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    /**
     * Foto lokal yang tersedia di public/images/store (1-9.jpg) dipetakan
     * ke tiap produk. Beberapa produk berbagi foto karena stok foto masih
     * terbatas; ganti path di sini saat foto khusus sudah tersedia.
     */
    public const MAP = [
        'Kaos Oversize Basic' => 'images/store/product-tee.jpg',
        'Kemeja Linen Relaxed' => 'images/store/hero-black.jpg',
        'Hoodie Fleece Daily' => 'images/store/product-hoodie.jpg',
        'Crewneck Cotton' => 'images/store/3.jpg',
        'Kemeja Oxford Slim' => 'images/store/8.jpg',
        'Jaket Bomber Ringan' => 'images/store/2.jpg',
        'Kaos Graphic Archive' => 'images/store/7.jpg',
        'Celana Chino Straight' => 'images/store/9.jpg',
        'Celana Kargo Utility' => 'images/store/9.jpg',
        'Cardigan Rajut Soft' => 'images/store/1.jpg',
        'Polo Shirt Pique' => 'images/store/4.jpg',
        'Tunik Linen Airy' => 'images/store/5.jpg',
        'Denim Jacket Classic' => 'images/store/2.jpg',
        'Kaos Striped Retro' => 'images/store/9.jpg',
        'Shirt Dress Minimal' => 'images/store/5.jpg',
        'Jogger Pants Comfort' => 'images/store/9.jpg',
        'Overshirt Flannel' => 'images/store/3.jpg',
        'Tank Top Ribbed' => 'images/store/6.jpg',
        'Blazer Relaxed Fit' => 'images/store/hero-black.jpg',
        'Skirt Pleated Midi' => 'images/store/9.jpg',
    ];

    public function run(): void
    {
        foreach (self::MAP as $name => $path) {
            Product::query()
                ->where('name', $name)
                ->update(['image_path' => $path]);
        }
    }
}
