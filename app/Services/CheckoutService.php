<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function createPendingOrder(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $cart = Cart::query()->where('user_id', $user->id)->with('items')->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'Keranjang masih kosong.']);
            }

            $variantIds = $cart->items->pluck('product_variant_id');
            $variants = ProductVariant::query()
                ->whereIn('id', $variantIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;

            foreach ($cart->items as $item) {
                $variant = $variants[$item->product_variant_id] ?? null;

                if (! $variant || ! $variant->is_active || $variant->product->trashed() || ! $variant->product->is_active) {
                    throw ValidationException::withMessages(['stock' => 'Salah satu produk tidak lagi tersedia.']);
                }

                if ($item->quantity > $variant->stock) {
                    throw ValidationException::withMessages([
                        'stock' => 'Stok '.$variant->product->name.' ('.$variant->size.' / '.$variant->color.') tidak mencukupi.',
                    ]);
                }

                $subtotal += $variant->price * $item->quantity;
            }

            $shippingFee = (int) config('store.shipping_fee');
            $total = $subtotal + $shippingFee;

            $order = Order::create([
                'user_id' => $user->id,
                'number' => 'INV-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'status' => 'pending_payment',
                'payment_status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total_amount' => $total,
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'postal_code' => $data['postal_code'],
                'notes' => $data['notes'] ?? null,
                'expires_at' => now()->addMinutes((int) config('store.payment_expiry_minutes')),
            ]);

            foreach ($cart->items as $item) {
                $variant = $variants[$item->product_variant_id];

                $order->items()->create([
                    'product_id' => $variant->product_id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'variant_label' => $variant->size.' / '.$variant->color,
                    'unit_price' => $variant->price,
                    'quantity' => $item->quantity,
                    'line_total' => $variant->price * $item->quantity,
                ]);

                $variant->decrement('stock', $item->quantity);
            }

            $order->payments()->create([
                'attempt_no' => 1,
                'gateway' => 'midtrans',
                'gateway_order_id' => $order->number.'-1',
                'amount' => $total,
                'status' => 'pending',
                'expires_at' => $order->expires_at,
            ]);

            $cart->items()->delete();

            return $order;
        });
    }
}
