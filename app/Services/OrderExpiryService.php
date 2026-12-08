<?php

namespace App\Services;

use App\Models\Order;

class OrderExpiryService
{
    public function __construct(private StockService $stock) {}

    public function expireIfDue(Order $order): bool
    {
        if ($order->status !== 'pending_payment' || $order->expires_at === null || $order->expires_at->isFuture()) {
            return false;
        }

        $order->payments()->where('status', 'pending')->update(['status' => 'expired']);
        $order->update([
            'payment_status' => 'expired',
            'status' => 'expired',
        ]);

        $this->stock->release($order);

        return true;
    }
}
