<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(private StockService $stock) {}

    public function retry(Order $order): Payment
    {
        return DB::transaction(function () use ($order) {
            $locked = Order::query()->lockForUpdate()->findOrFail($order->id);

            if (! in_array($locked->payment_status, ['expired', 'failed'], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ulang hanya tersedia untuk pesanan kedaluwarsa atau gagal.',
                ]);
            }

            if ($locked->stock_released_at !== null && ! $this->stock->reserve($locked)) {
                throw ValidationException::withMessages(['stock' => 'Stok tidak tersedia untuk pembayaran ulang.']);
            }

            $attempt = ((int) $locked->payments()->max('attempt_no')) + 1;
            $expiresAt = now()->addMinutes((int) config('store.payment_expiry_minutes'));

            $payment = $locked->payments()->create([
                'attempt_no' => $attempt,
                'gateway' => 'midtrans',
                'gateway_order_id' => $locked->number.'-'.$attempt,
                'amount' => $locked->total_amount,
                'status' => 'pending',
                'expires_at' => $expiresAt,
            ]);

            $locked->update([
                'payment_status' => 'pending',
                'status' => 'pending_payment',
                'expires_at' => $expiresAt,
            ]);

            return $payment;
        });
    }
}
