<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->when($request->filled('q'), fn ($query) => $query->where('name', 'like', '%'.$request->string('q').'%'))
            ->when($request->filled('size') || $request->filled('color'), function ($query) use ($request) {
                $query->whereHas('variants', function ($variants) use ($request) {
                    $variants->where('is_active', true)
                        ->when($request->filled('size'), fn ($q) => $q->where('size', $request->string('size')))
                        ->when($request->filled('color'), fn ($q) => $q->where('color', $request->string('color')));
                });
            })
            ->with(['variants' => fn ($query) => $query->where('is_active', true)])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'sizes' => ProductVariant::query()->distinct()->orderBy('size')->pluck('size'),
            'colors' => ProductVariant::query()->distinct()->orderBy('color')->pluck('color'),
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        return view('products.show', [
            'product' => $product->load(['variants' => fn ($query) => $query->where('is_active', true)->orderBy('size')]),
        ]);
    }
}
