<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\MidtransGateway;
use App\Services\MidtransWebhookService;
use App\Services\OrderExpiryService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(
        Request $request,
        Order $order,
        OrderExpiryService $expiry,
        MidtransGateway $gateway,
        MidtransWebhookService $webhook,
    ): View {
        abort_unless($order->user_id === $request->user()->id, 403);

        $expiry->expireIfDue($order);
        $order->refresh();

        $this->syncWithGateway($order, $gateway, $webhook);
        $order->refresh();

        return view('payments.show', [
            'order' => $order->load(['items', 'latestPayment']),
            'payment' => $order->latestPayment,
        ]);
    }

    private function syncWithGateway(Order $order, MidtransGateway $gateway, MidtransWebhookService $webhook): void
    {
        if ($order->payment_status !== 'pending') {
            return;
        }

        $payment = $order->latestPayment;

        if (! $payment?->gateway_order_id) {
            return;
        }

        $throttleKey = 'midtrans-status:'.$payment->gateway_order_id;

        if (! Cache::add($throttleKey, true, 8)) {
            return;
        }

        $status = $gateway->fetchStatus($payment);

        if ($status !== null) {
            $webhook->syncStatus($payment, $status);
        }
    }

    public function retry(Request $request, Order $order, PaymentService $payments, MidtransGateway $gateway): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if (! in_array($order->payment_status, ['expired', 'failed'], true)) {
            abort(403);
        }

        $payment = $payments->retry($order);

        try {
            $gateway->createSnapTransaction($payment);
        } catch (\Throwable $exception) {
            report($exception);
        }

        return redirect()->route('payments.show', $order)->with('status', 'Pembayaran baru dibuat.');
    }
}
