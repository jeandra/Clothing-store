<x-store-layout :title="'Pesanan '.$order->number">
    <a href="{{ route('orders.index') }}" data-reveal="fade" class="inline-flex items-center gap-2 text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <path d="M19 12H5M11 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Semua pesanan
    </a>

    <div class="mt-5 grid gap-6 lg:grid-cols-[1fr_340px] lg:items-start">
        <div data-reveal class="rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-6">
            <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">Detail pesanan</p>
            <h1 class="editorial-title mt-2 text-3xl sm:text-4xl">{{ $order->number }}</h1>
            <p class="mt-2 text-sm text-[#A8A29E]">Dibuat {{ $order->created_at->format('d M Y, H:i') }}</p>

            <ul class="mt-6 divide-y divide-white/10">
                @foreach ($order->items as $item)
                    <li class="flex flex-wrap items-center justify-between gap-3 py-4 text-sm">
                        <div class="flex items-center gap-3">
                            <div class="product-media aspect-[4/5] w-14 shrink-0">
                                @if ($item->productVariant?->product?->image_path)
                                    <img src="{{ asset($item->productVariant->product->image_path) }}" alt="" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center">
                                        <span class="font-heading text-sm italic text-white/25">ARIA</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium">{{ $item->product_name }}</p>
                                <p class="mt-0.5 text-xs text-[#A8A29E]">{{ $item->variant_label }} × {{ $item->quantity }}</p>
                            </div>
                        </div>
                        <p class="whitespace-nowrap">Rp {{ number_format($item->line_total, 0, ',', '.') }}</p>
                    </li>
                @endforeach
            </ul>

            <dl class="mt-4 space-y-2 border-t border-white/10 pt-4 text-sm">
                <div class="flex justify-between">
                    <dt class="text-[#A8A29E]">Subtotal</dt>
                    <dd>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-[#A8A29E]">Ongkir</dt>
                    <dd>Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between border-t border-white/10 pt-2 text-base font-medium">
                    <dt>Total</dt>
                    <dd class="text-[#FDBA74]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </div>

        <aside data-reveal="right" class="space-y-4">
            <div data-testid="order-status" class="glass-panel p-5 text-sm">
                <h2 class="font-heading text-xl italic text-[#FDBA74]">Status</h2>
                <div class="mt-4 space-y-2">
                    <p class="flex justify-between gap-4">
                        <span class="text-[#A8A29E]">Pesanan</span>
                        <span class="font-medium">{{ $order->status }}</span>
                    </p>
                    <p class="flex justify-between gap-4">
                        <span class="text-[#A8A29E]">Pembayaran</span>
                        <span class="font-medium">{{ $order->payment_status }}</span>
                    </p>
                </div>
                @if ($order->shipment)
                    <div class="mt-4 rounded-xl border border-white/10 bg-white/5 p-3">
                        <p class="text-xs uppercase tracking-[0.18em] text-[#A8A29E]">Pengiriman</p>
                        <p class="mt-1">{{ $order->shipment->courier ?? '-' }}</p>
                        <p class="font-medium text-[#FDBA74]">{{ $order->shipment->tracking_number }}</p>
                    </div>
                @endif
            </div>

            <div class="rounded-[22px] border border-white/10 bg-[#121214] p-5 text-sm">
                <h2 class="font-heading text-xl italic text-[#FDBA74]">Alamat</h2>
                <p class="mt-3 font-medium">{{ $order->recipient_name }}</p>
                <p class="text-[#A8A29E]">{{ $order->phone }}</p>
                <p class="mt-2 leading-relaxed">{{ $order->address }}</p>
                <p class="text-[#A8A29E]">{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
                @if ($order->notes)
                    <p class="mt-3 text-xs text-[#78716C]">Catatan: {{ $order->notes }}</p>
                @endif
            </div>

            @if (in_array($order->payment_status, ['pending', 'expired', 'failed'], true))
                <a href="{{ route('payments.show', $order) }}" class="pill w-full border-transparent bg-[#EA580C] px-5 py-3 font-medium text-white hover:bg-[#C2410C]">
                    {{ $order->payment_status === 'pending' ? 'Lanjut ke pembayaran' : 'Coba bayar lagi' }}
                </a>
            @endif
        </aside>
    </div>
</x-store-layout>
