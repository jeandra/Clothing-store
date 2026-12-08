<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class MidtransGateway
{
    public function createSnapTransaction(Payment $payment): void
    {
        $serverKey = (string) config('store.midtrans.server_key');

        if ($serverKey === '') {
            return;
        }

        $order = $payment->order;

        $request = Http::withBasicAuth($serverKey, '')
            ->acceptJson();

        $notificationUrl = (string) config('store.midtrans.notification_url');
        if ($notificationUrl !== '') {
            $request = $request->withHeader('X-Override-Notification', $notificationUrl);
        }

        $response = $request
            ->post((string) config('store.midtrans.snap_url'), [
                'transaction_details' => [
                    'order_id' => $payment->gateway_order_id,
                    'gross_amount' => $payment->amount,
                ],
                'expiry' => [
                    'unit' => 'minutes',
                    'duration' => (int) config('store.payment_expiry_minutes'),
                ],
                'customer_details' => [
                    'first_name' => $order->recipient_name,
                    'phone' => $order->phone,
                ],
                'callbacks' => [
                    'finish' => route('payments.show', $order),
                    'unfinish' => route('payments.show', $order),
                    'error' => route('payments.show', $order),
                ],
            ])
            ->throw()
            ->json();

        $payment->update([
            'payload' => [
                'token' => $response['token'] ?? null,
                'redirect_url' => $response['redirect_url'] ?? null,
            ],
        ]);
    }

    /**
     * Query the current transaction status straight from Midtrans.
     * Uses the Snap status endpoint when a token is stored (the core API
     * can be restricted by key permissions), falling back to the core API.
     * Returns null when credentials are missing or the request fails.
     *
     * @return array<string, mixed>|null
     */
    public function fetchStatus(Payment $payment): ?array
    {
        $serverKey = (string) config('store.midtrans.server_key');

        if ($serverKey === '') {
            return null;
        }

        $token = $payment->payload['token'] ?? null;

        $url = $token
            ? (string) config('store.midtrans.snap_url').'/'.$token.'/status'
            : (string) config('store.midtrans.api_url').'/v2/'.$payment->gateway_order_id.'/status';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(5)
                ->get($url);
        } catch (\Throwable) {
            return null;
        }

        return $response->successful() ? $response->json() : null;
    }
}
