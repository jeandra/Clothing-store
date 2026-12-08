<?php

namespace App\Http\Controllers;

use App\Services\CheckoutService;
use App\Services\MidtransGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $cart = $request->user()->cart()->with('items.variant.product')->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        return view('checkout.index', [
            'cart' => $cart,
            'subtotal' => $cart->items->sum(fn ($item) => $item->variant->price * $item->quantity),
            'shippingFee' => (int) config('store.shipping_fee'),
        ]);
    }

    public function store(Request $request, CheckoutService $checkout, MidtransGateway $gateway): RedirectResponse
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?:\+62|0)8[1-9][0-9]{8,9}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $order = $checkout->createPendingOrder($request->user(), $data);

        try {
            $gateway->createSnapTransaction($order->latestPayment);
        } catch (\Throwable $exception) {
            report($exception);
        }

        return redirect()->route('payments.show', $order);
    }
}
