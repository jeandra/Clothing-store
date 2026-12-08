<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $withVariants = [
            'variants' => fn ($query) => $query->where('is_active', true)->orderBy('size'),
        ];

        $featured = Product::query()
            ->where('is_active', true)
            ->whereNotNull('image_path')
            ->with($withVariants)
            ->latest('id')
            ->take(4)
            ->get();

        if ($featured->isEmpty()) {
            $featured = Product::query()
                ->where('is_active', true)
                ->with($withVariants)
                ->latest('id')
                ->take(4)
                ->get();
        }

        return view('home', ['featured' => $featured]);
    }
}
