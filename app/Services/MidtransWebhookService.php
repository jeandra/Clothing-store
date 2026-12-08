<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\WebhookEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MidtransWebhookService
{
    public function __construct(private StockService $stock) {}

    /**
     * @return array{status: int, message: string}
     */
    public function handle(array $payload): array
    {
        $validator = Validator::make($payload, [
            'order_id' => ['required', 'string'],
            'transaction_id' => ['required', 'string'],
            'transaction_status' => ['required', 'string'],
            'status_code' => ['required', 'string'],
            'gross_amount' => ['required'],
            'signature_key' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return ['status' => 422, 'message' => 'Payload tidak lengkap.'];
        }

        $signatureKey = (string) config('store.midtrans.signature_secret_key');
        if ($signatureKey === '') {
            $signatureKey = (string) config('store.midtrans.server_key');
        }
        $expected = hash('sha512', $payload['order_id'].$payload['status_code'].$payload['gross_amount'].$signatureKey);

        if ($signatureKey === '' || ! hash_equals($expected, $payload['signature_key'])) {
            return ['status' => 422, 'message' => 'Signature tidak valid.'];
        }

        $eventKey = $payload['transaction_id'].':'.$payload['transaction_status'].':'.$payload['status_code'];
        $event = WebhookEvent::firstOrCreate(
            ['event_key' => $eventKey],
            ['gateway' => 'midtrans', 'payload' => $payload],
        );

        if (! $event->wasRecentlyCreated && $event->processed_at !== null) {
            return ['status' => 200, 'message' => 'Duplikat diabaikan.'];
        }

        $payment = Payment::query()->where('gateway_order_id', $payload['order_id'])->first();

        if (! $payment) {
            return ['status' => 404, 'message' => 'Pembayaran tidak dikenal.'];
        }

        if ((int) $payment->amount !== (int) $payload['gross_amount']) {
            $event->update(['processed_at' => now()]);

            return ['status' => 422, 'message' => 'Nominal tidak cocok.'];
        }

        DB::transaction(function () use ($payment, $payload, $event) {
            $lockedPayment = Payment::query()->lockForUpdate()->find($payment->id);
            $order = Order::query()->lockForUpdate()->find($lockedPayment->order_id);
            $status = $this->mapStatus($payload['transaction_status']);

            if ($status === 'paid') {
                $this->markPaid($order, $lockedPayment);
            } elseif ($status === 'expired' || $status === 'failed') {
                $this->markUnpaid($order, $lockedPayment, $status);
            } else {
                $lockedPayment->update(['status' => 'pending', 'payload' => $payload]);
            }

            $event->update(['processed_at' => now()]);
        });

        return ['status' => 200, 'message' => 'OK'];
    }

    /**
     * Reconcile a payment with a status payload fetched from Midtrans
     * (the status API does not carry a signature_key, so this path is only
     * used for reads we initiated ourselves).
     *
     * @param  array<string, mixed>  $statusPayload
     */
    public function syncStatus(Payment $payment, array $statusPayload): void
    {
        if (($statusPayload['order_id'] ?? null) !== $payment->gateway_order_id) {
            return;
        }

        if ((int) $payment->amount !== (int) ($statusPayload['gross_amount'] ?? 0)) {
            return;
        }

        $status = $this->mapStatus((string) ($statusPayload['transaction_status'] ?? 'pending'));

        DB::transaction(function () use ($payment, $status) {
            $lockedPayment = Payment::query()->lockForUpdate()->find($payment->id);
            $order = Order::query()->lockForUpdate()->find($lockedPayment->order_id);

            if ($status === 'paid') {
                $this->markPaid($order, $lockedPayment);

                return;
            }

            if ($lockedPayment->status === 'paid' || $order->payment_status === 'paid') {
                return;
            }

            if ($status === 'expired' || $status === 'failed') {
                $this->markUnpaid($order, $lockedPayment, $status);
            }
        });
    }

    private function mapStatus(string $transactionStatus): string
    {
        return match ($transactionStatus) {
            'settlement', 'capture' => 'paid',
            'expire' => 'expired',
            'deny', 'cancel', 'failure' => 'failed',
            default => 'pending',
        };
    }

    private function markPaid(Order $order, Payment $payment): void
    {
        if ($payment->status === 'paid' || $order->payment_status === 'paid') {
            return;
        }

        $payment->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $order->update(['payment_status' => 'paid']);

        if ($order->stock_released_at !== null) {
            if ($this->stock->reserve($order)) {
                $order->update(['status' => 'processing']);
            } else {
                // short: settling after expiry with stock gone needs manual refund.
                $order->update(['status' => 'cancelled']);
            }

            return;
        }

        if ($order->status === 'pending_payment') {
            $order->update(['status' => 'processing']);
        }
    }

    private function markUnpaid(Order $order, Payment $payment, string $status): void
    {
        if ($payment->status === 'paid' || $order->payment_status === 'paid') {
            return;
        }

        $payment->update(['status' => $status]);

        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => $status,
                'status' => 'expired',
            ]);
            $this->stock->release($order);
        }
    }
}
