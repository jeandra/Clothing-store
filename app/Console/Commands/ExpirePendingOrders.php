<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\OrderExpiryService;
use Illuminate\Console\Command;

class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire-pending';

    protected $description = 'Tutup order pending yang melewati batas pembayaran dan kembalikan stok';

    public function handle(OrderExpiryService $expiry): int
    {
        Order::query()
            ->where('status', 'pending_payment')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->chunkById(100, function ($orders) use ($expiry) {
                foreach ($orders as $order) {
                    $expiry->expireIfDue($order);
                }
            });

        return self::SUCCESS;
    }
}
