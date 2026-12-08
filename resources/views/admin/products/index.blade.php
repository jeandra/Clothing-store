<x-store-layout title="Admin Produk · ARIA">
    <div class="mb-6 flex flex-wrap items-end justify-between gap-3 border-b border-white/10 pb-6">
        <div>
            <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">Admin</p>
            <h1 class="editorial-title mt-2 text-3xl">Produk</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="pill border-transparent bg-[#EA580C] px-5 py-2.5 font-medium text-white hover:bg-[#C2410C]">
            Tambah produk
        </a>
    </div>

    <div class="overflow-x-auto rounded-[22px] border border-white/10 bg-[#121214]">
        <table class="min-w-full text-sm">
            <thead class="bg-white/5 text-left">
                <tr>
                    <th class="px-4 py-3 font-medium">Nama</th>
                    <th class="px-4 py-3 font-medium">Harga</th>
                    <th class="px-4 py-3 font-medium">Varian</th>
                    <th class="px-4 py-3 font-medium">Stok</th>
                    <th class="px-4 py-3 font-medium">Aktif</th>
                    <th class="px-4 py-3"><span class="sr-only">Aksi</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach ($products as $product)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                        <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">{{ $product->variants->count() }}</td>
                        <td class="px-4 py-3">{{ $product->variants->sum('stock') }}</td>
                        <td class="px-4 py-3">{{ $product->is_active ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.products.edit', $product) }}" class="rounded font-medium text-[#FDBA74] hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">Kelola</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 [&_a]:rounded-full [&_a]:border [&_a]:border-white/10 [&_a]:px-4 [&_a]:py-2 [&_a]:text-sm [&_a]:text-[#D6D3D1] [&_a:hover]:bg-white/10 [&_span]:text-[#A8A29E]">
        {{ $products->links() }}
    </div>
</x-store-layout>
