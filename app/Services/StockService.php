<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class StockService
{
    public function release(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $locked = Order::query()->lockForUpdate()->find($order->id);

            if (! $locked || $locked->stock_released_at !== null) {
                return;
            }

            foreach ($locked->items as $item) {
                if ($item->product_variant_id) {
                    ProductVariant::withTrashed()
                        ->whereKey($item->product_variant_id)
                        ->increment('stock', $item->quantity);
                }
            }

            $locked->update(['stock_released_at' => now()]);
            $order->setRawAttributes($locked->getAttributes(), true);
        });
    }

    public function reserve(Order $order): bool
    {
        return DB::transaction(function () use ($order) {
            $locked = Order::query()->lockForUpdate()->find($order->id);
            $items = $locked->items()->whereNotNull('product_variant_id')->get();
            $variants = ProductVariant::withTrashed()
                ->whereIn('id', $items->pluck('product_variant_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $variant = $variants[$item->product_variant_id] ?? null;

                if (! $variant || $variant->stock < $item->quantity) {
                    return false;
                }
            }

            foreach ($items as $item) {
                $variants[$item->product_variant_id]->decrement('stock', $item->quantity);
            }

            $locked->update(['stock_released_at' => null]);
            $order->setRawAttributes($locked->getAttributes(), true);

            return true;
        });
    }
}
