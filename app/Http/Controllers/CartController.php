<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->user()->cart()->firstOrCreate();
        $cart->load(['items.variant.product']);

        return view('cart.index', [
            'cart' => $cart,
            'subtotal' => $cart->items->sum(fn ($item) => $item->variant->price * $item->quantity),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_variant_id' => ['required', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $variant = ProductVariant::query()->where('is_active', true)->findOrFail($data['product_variant_id']);
        $cart = $request->user()->cart()->firstOrCreate();
        $item = $cart->items()->firstOrNew(['product_variant_id' => $variant->id]);
        $newQuantity = ($item->exists ? $item->quantity : 0) + $data['quantity'];

        if ($newQuantity > $variant->stock) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi. Tersedia '.$variant->stock.' item.'])->withInput();
        }

        $item->quantity = $newQuantity;
        $item->save();

        return redirect()->route('cart.index')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->user()->cart()->firstOrCreate();
        $item = $cart->items()->where('product_variant_id', $variant->id)->firstOrFail();

        if ($data['quantity'] > $variant->stock) {
            return back()->withErrors(['quantity' => 'Stok tidak mencukupi. Tersedia '.$variant->stock.' item.']);
        }

        $item->update(['quantity' => $data['quantity']]);

        return redirect()->route('cart.index')->with('status', 'Keranjang diperbarui.');
    }

    public function destroy(Request $request, ProductVariant $variant): RedirectResponse
    {
        $cart = $request->user()->cart()->firstOrCreate();
        $cart->items()->where('product_variant_id', $variant->id)->delete();

        return redirect()->route('cart.index')->with('status', 'Item dihapus dari keranjang.');
    }
}
