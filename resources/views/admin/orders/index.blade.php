<x-store-layout title="Admin Pesanan · ARIA">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3 border-b border-white/10 pb-6">
        <div>
            <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">Admin</p>
            <h1 class="editorial-title mt-2 text-3xl">Pesanan</h1>
        </div>

        <form method="GET" class="flex items-end gap-2">
            <div>
                <label for="status" class="mb-1 block text-[11px] uppercase tracking-[0.18em] text-[#A8A29E]">Filter status</label>
                <select id="status" name="status" class="field-dark">
                    <option value="">Semua</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="pill px-4 py-2.5 text-sm font-medium hover:bg-white/10">Terapkan</button>
        </form>
    </div>

    <div class="overflow-x-auto rounded-[22px] border border-white/10 bg-[#121214]">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left">
                <tr>
                    <th class="px-4 py-3 font-medium">Nomor</th>
                    <th class="px-4 py-3 font-medium">Pembeli</th>
                    <th class="px-4 py-3 font-medium">Total</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Resi</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach ($orders as $order)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 font-medium">{{ $order->number }}</td>
                        <td class="px-4 py-3">{{ $order->user->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $order->status }}<br><span class="text-[#A8A29E]">{{ $order->payment_status }}</span></td>
                        <td class="px-4 py-3">{{ $order->shipment?->tracking_number ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="rounded font-medium text-[#FDBA74] hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">Detail</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 [&_a]:rounded-full [&_a]:border [&_a]:border-white/10 [&_a]:px-4 [&_a]:py-2 [&_a]:text-sm [&_a]:text-[#D6D3D1] [&_a:hover]:bg-white/10 [&_span]:text-[#A8A29E]">
        {{ $orders->links() }}
    </div>
</x-store-layout>
