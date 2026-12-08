<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    public function ship(Order $order, ?string $courier, ?string $trackingNumber): void
    {
        if ($order->status !== 'processing') {
            throw ValidationException::withMessages([
                'status' => 'Hanya pesanan yang sudah dibayar yang dapat dikirim.',
            ]);
        }

        if (! $trackingNumber) {
            throw ValidationException::withMessages([
                'tracking_number' => 'Nomor resi wajib diisi.',
            ]);
        }

        $order->shipment()->updateOrCreate([], [
            'courier' => $courier,
            'tracking_number' => $trackingNumber,
            'shipped_at' => now(),
        ]);

        $order->update(['status' => 'shipped']);
    }

    public function complete(Order $order): void
    {
        if ($order->status !== 'shipped') {
            throw ValidationException::withMessages([
                'status' => 'Hanya pesanan yang sudah dikirim yang dapat diselesaikan.',
            ]);
        }

        $order->update(['status' => 'completed']);
    }
}
