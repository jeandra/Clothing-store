<x-store-layout title="Pesanan · ARIA">
    <section data-reveal class="flex flex-col gap-4 border-b border-white/10 pb-8 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-[11px] uppercase tracking-[0.38em] text-[#FDBA74]">Riwayat</p>
            <h1 class="editorial-title mt-3 text-4xl sm:text-5xl">Pesanan saya</h1>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
            Belanja lagi
        </a>
    </section>

    @if ($orders->isEmpty())
        <div data-reveal class="mt-8 rounded-[24px] border border-white/10 bg-white/5 p-10 text-center">
            <p class="font-heading text-2xl italic text-[#FDBA74]">Belum ada pesanan.</p>
            <p class="mt-2 text-sm text-[#A8A29E]">Pesanan pertama kamu akan muncul di sini.</p>
            <a href="{{ route('products.index') }}" class="pill mt-6 border-transparent bg-[#EA580C] px-6 py-3 font-medium text-white hover:bg-[#C2410C]">
                Mulai belanja
            </a>
        </div>
    @else
        <div data-reveal-group class="mt-8 space-y-3">
            @foreach ($orders as $order)
                <a href="{{ route('orders.show', $order) }}" data-reveal class="group block rounded-[22px] border border-white/10 bg-[#121214] p-5 transition-colors hover:border-white/25 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium">{{ $order->number }}</p>
                            <p class="mt-1 text-xs text-[#A8A29E]">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            <p class="mt-2 text-xs text-[#78716C]">{{ $order->items()->count() }} item · {{ $order->recipient_name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-base text-[#FDBA74]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <div class="mt-2 flex flex-wrap justify-end gap-1.5">
                                <span class="rounded-full border border-white/15 px-2.5 py-1 text-[10px] uppercase tracking-[0.14em] text-[#D6D3D1]">{{ $order->status }}</span>
                                <span class="rounded-full border border-white/15 px-2.5 py-1 text-[10px] uppercase tracking-[0.14em] text-[#A8A29E]">{{ $order->payment_status }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-10 [&_a]:rounded-full [&_a]:border [&_a]:border-white/10 [&_a]:px-4 [&_a]:py-2 [&_a]:text-sm [&_a]:text-[#D6D3D1] [&_a:hover]:bg-white/10 [&_span]:text-[#A8A29E]">
            {{ $orders->links() }}
        </div>
    @endif
</x-store-layout>
