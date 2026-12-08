<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with(['user', 'shipment'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => ['pending_payment', 'processing', 'shipped', 'completed', 'expired', 'cancelled'],
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['items', 'payments', 'shipment', 'user']),
        ]);
    }

    public function ship(Request $request, Order $order, OrderStatusService $status): RedirectResponse
    {
        $data = $request->validate([
            'courier' => ['nullable', 'string', 'max:50'],
            'tracking_number' => ['required', 'string', 'max:100'],
        ]);

        $status->ship($order, $data['courier'] ?? null, $data['tracking_number']);

        return back()->with('status', 'Pesanan ditandai dikirim.');
    }

    public function complete(Order $order, OrderStatusService $status): RedirectResponse
    {
        $status->complete($order);

        return back()->with('status', 'Pesanan diselesaikan.');
    }
}
