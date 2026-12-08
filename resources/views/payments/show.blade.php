<x-store-layout title="Pembayaran · ARIA">
    @php
        $paymentLabels = [
            'pending' => 'Menunggu pembayaran',
            'paid' => 'Dibayar',
            'expired' => 'Kedaluwarsa',
            'failed' => 'Gagal',
        ];
        $orderLabels = [
            'pending_payment' => 'Menunggu Pembayaran',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'expired' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
        ];
        $isPaid = $order->payment_status === 'paid';
        $isExpired = in_array($order->payment_status, ['expired', 'failed'], true);
        $isPending = ! $isPaid && ! $isExpired;
    @endphp

    <div class="mx-auto max-w-xl">
        <div class="text-center">
            <p class="text-[11px] uppercase tracking-[0.38em] text-[#FDBA74]">Pembayaran</p>
            <h1 class="editorial-title mt-3 text-4xl sm:text-5xl">{{ $isPaid ? 'Pembayaran berhasil' : 'Selesaikan pesanan' }}</h1>
            <p class="mt-3 text-sm text-[#A8A29E]">Pesanan {{ $order->number }}</p>
        </div>

        <div data-testid="payment-card" data-reveal class="glass-panel mt-8 p-6 sm:p-8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Total pembayaran</p>
                    <p class="mt-2 text-3xl font-medium text-[#FDBA74] sm:text-4xl">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </div>
                <span @class([
                    'rounded-full border px-3 py-1 text-[11px] uppercase tracking-[0.16em]',
                    'border-emerald-400/40 bg-emerald-400/10 text-emerald-200' => $isPaid,
                    'border-red-400/40 bg-red-400/10 text-red-200' => $isExpired,
                    'border-white/15 text-[#D6D3D1]' => $isPending,
                ])>
                    {{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}
                </span>
            </div>

            <div class="mt-5 grid gap-2 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm">
                <p class="flex justify-between gap-4">
                    <span class="text-[#A8A29E]">Status pesanan</span>
                    <span>{{ $orderLabels[$order->status] ?? $order->status }}</span>
                </p>
                <p class="flex justify-between gap-4">
                    <span class="text-[#A8A29E]">Status pembayaran</span>
                    <span>{{ $paymentLabels[$order->payment_status] ?? $order->payment_status }}</span>
                </p>
                @if ($order->expires_at && ! $isPaid)
                    <p class="flex justify-between gap-4">
                        <span class="text-[#A8A29E]">Bayar sebelum</span>
                        <span>{{ $order->expires_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                    </p>
                @endif
                @if ($isPaid && $order->latestPayment?->paid_at)
                    <p class="flex justify-between gap-4">
                        <span class="text-[#A8A29E]">Dibayar pada</span>
                        <span>{{ $order->latestPayment->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</span>
                    </p>
                @endif
            </div>

            @if ($isPaid)
                <div data-testid="payment-paid" class="mt-5 rounded-2xl border border-emerald-400/30 bg-emerald-400/10 p-6 text-center">
                    <svg class="mx-auto h-10 w-10 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8 12.5 2.5 2.5L16 9.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <h2 class="mt-3 text-lg font-semibold text-emerald-200">Pembayaran diterima</h2>
                    <p class="mt-1 text-sm leading-relaxed text-[#D6D3D1]">
                        Terima kasih, pembayaran pesanan ini sudah kami terima. Admin akan segera memproses pengiriman.
                    </p>
                    <a href="{{ route('orders.show', $order) }}" class="pill mt-4 inline-flex border-transparent bg-[#EA580C] px-5 py-3 font-medium text-white hover:bg-[#C2410C]">
                        Lihat detail pesanan
                    </a>
                </div>
            @elseif ($isExpired)
                <div data-testid="payment-expired" class="mt-5 rounded-2xl border border-red-400/30 bg-red-400/10 p-6 text-center">
                    <h2 class="text-lg font-semibold text-red-200">Pembayaran kedaluwarsa</h2>
                    <p class="mt-1 text-sm leading-relaxed text-[#D6D3D1]">
                        Batas waktu pembayaran sudah lewat dan stok sudah dikembalikan. Kamu bisa membuat pembayaran baru untuk pesanan ini.
                    </p>
                    <form method="POST" action="{{ route('payments.retry', $order) }}" class="mt-4">
                        @csrf
                        <button type="submit" class="w-full cursor-pointer rounded-full border border-[#EA580C] px-5 py-3 text-sm font-semibold text-[#FDBA74] transition-colors hover:bg-[#EA580C]/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
                            Coba bayar lagi
                        </button>
                    </form>
                </div>
            @else
                <div class="mt-5 rounded-2xl border border-dashed border-white/20 p-6 text-center">
                    <p class="text-[11px] uppercase tracking-[0.28em] text-[#A8A29E]">QRIS · Midtrans Sandbox</p>
                    <p class="mt-2 text-sm font-medium text-[#FDBA74]">Menunggu pembayaran</p>
                    @if ($payment?->payload['redirect_url'] ?? null)
                        <p class="mt-1 text-sm text-[#D6D3D1]">Selesaikan pembayaran di halaman sandbox Midtrans.</p>
                        <a href="{{ $payment->payload['redirect_url'] }}" target="_blank" rel="noopener noreferrer" class="pill mt-4 inline-flex border-transparent bg-[#EA580C] px-5 py-3 font-medium text-white hover:bg-[#C2410C]">
                            Buka pembayaran sandbox
                        </a>
                    @elseif (! config('store.midtrans.server_key'))
                        <p class="mt-2 text-sm leading-relaxed text-[#A8A29E]">
                            Kredensial Midtrans Sandbox belum diatur. Isi <code class="text-[#FDBA74]">MIDTRANS_SERVER_KEY</code> untuk membuat transaksi sandbox.
                        </p>
                    @else
                        <p class="mt-2 text-sm leading-relaxed text-[#A8A29E]">
                            Transaksi pembayaran sedang disiapkan. Muat ulang halaman ini sebentar lagi.
                        </p>
                    @endif
                    <p class="mt-4 text-xs text-[#78716C]">Halaman ini menyegarkan otomatis setiap 10 detik.</p>
                    <span data-testid="payment-auto-refresh" class="sr-only">Pemantauan status pembayaran aktif</span>
                </div>
            @endif

            <div class="mt-6 flex flex-wrap justify-center gap-3 text-sm">
                <a href="{{ route('orders.show', $order) }}" class="pill px-4 py-2 text-[#D6D3D1] hover:bg-white/10">Detail pesanan</a>
                <a href="{{ route('products.index') }}" class="pill px-4 py-2 text-[#D6D3D1] hover:bg-white/10">Kembali ke katalog</a>
            </div>
        </div>
    </div>

    @if ($isPending)
        <script>
            window.setTimeout(function () {
                window.location.reload();
            }, 10000);
        </script>
    @endif
</x-store-layout>
