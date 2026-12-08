<x-store-layout :title="'Admin · '.$order->number">
    <a href="{{ route('admin.orders.index') }}" class="text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74]">&larr; Semua pesanan</a>

    <div class="mt-2 grid gap-6 lg:grid-cols-[1fr_340px] lg:items-start">
        <div class="rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-6">
            <h1 class="editorial-title text-2xl sm:text-3xl">{{ $order->number }}</h1>
            <p class="mt-1 text-sm text-[#A8A29E]">{{ $order->user->name }} · {{ $order->user->email }}</p>

            <ul class="mt-5 divide-y divide-white/10">
                @foreach ($order->items as $item)
                    <li class="flex justify-between gap-3 py-3 text-sm">
                        <span>
                            <span class="block font-medium">{{ $item->product_name }}</span>
                            <span class="text-[#A8A29E]">{{ $item->variant_label }} × {{ $item->quantity }}</span>
                        </span>
                        <span class="whitespace-nowrap">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>

            <p class="mt-4 text-sm">Total: <span class="font-semibold text-[#FDBA74]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span></p>
            <p class="mt-1 text-sm">Status pesanan: <span class="font-medium">{{ $order->status }}</span></p>
            <p class="text-sm">Status pembayaran: <span class="font-medium">{{ $order->payment_status }}</span></p>

            <div class="mt-4 rounded-2xl border border-white/10 bg-white/5 p-4 text-sm">
                <p class="text-[11px] uppercase tracking-[0.18em] text-[#A8A29E]">Alamat pengiriman</p>
                <p class="mt-2 font-medium">{{ $order->recipient_name }} · {{ $order->phone }}</p>
                <p class="text-[#D6D3D1]">{{ $order->address }}</p>
                <p class="text-[#D6D3D1]">{{ $order->city }}, {{ $order->province }} {{ $order->postal_code }}</p>
            </div>
        </div>

        <aside class="space-y-4">
            @if ($errors->any())
                <div class="rounded-2xl border border-[#DC2626]/40 bg-[#DC2626]/10 px-4 py-3" role="alert">
                    <ul class="list-disc pl-5 text-sm text-[#FCA5A5]">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.orders.ship', $order) }}" class="space-y-3 rounded-[22px] border border-white/10 bg-[#121214] p-5">
                @csrf
                @method('PATCH')
                <h2 class="font-heading text-lg italic text-[#FDBA74]">Kirim pesanan</h2>
                <div>
                    <label for="courier" class="mb-1 block text-[11px] uppercase tracking-[0.18em] text-[#A8A29E]">Kurir</label>
                    <input id="courier" name="courier" value="{{ old('courier', $order->shipment?->courier) }}" class="field-dark">
                </div>
                <div>
                    <label for="tracking_number" class="mb-1 block text-[11px] uppercase tracking-[0.18em] text-[#A8A29E]">Nomor resi</label>
                    <input id="tracking_number" name="tracking_number" value="{{ old('tracking_number', $order->shipment?->tracking_number) }}" required class="field-dark">
                </div>
                <button type="submit" @disabled($order->status !== 'processing') class="w-full cursor-pointer rounded-full bg-[#EA580C] px-4 py-2.5 font-medium text-white transition-colors hover:bg-[#C2410C] disabled:cursor-not-allowed disabled:bg-white/10 disabled:text-[#78716C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
                    Tandai dikirim
                </button>
            </form>

            <form method="POST" action="{{ route('admin.orders.complete', $order) }}" class="rounded-[22px] border border-white/10 bg-[#121214] p-5">
                @csrf
                @method('PATCH')
                <h2 class="font-heading text-lg italic text-[#FDBA74]">Selesaikan</h2>
                <p class="mt-1 text-sm text-[#A8A29E]">Tandai pesanan sudah diterima pembeli.</p>
                <button type="submit" @disabled($order->status !== 'shipped') class="mt-3 w-full cursor-pointer rounded-full border border-white/15 px-4 py-2.5 font-medium transition-colors hover:bg-white/10 disabled:cursor-not-allowed disabled:text-[#78716C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
                    Tandai selesai
                </button>
            </form>

            <div class="rounded-[22px] border border-white/10 bg-[#121214] p-5 text-sm">
                <h2 class="font-heading text-lg italic text-[#FDBA74]">Pembayaran</h2>
                @forelse ($order->payments as $payment)
                    <p class="mt-2">Percobaan {{ $payment->attempt_no }}: <span class="font-medium">{{ $payment->status }}</span></p>
                @empty
                    <p class="mt-2 text-[#78716C]">Belum ada transaksi.</p>
                @endforelse
            </div>
        </aside>
    </div>
</x-store-layout>
