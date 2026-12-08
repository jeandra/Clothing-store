<x-store-layout :title="$product->name.' · ARIA'">
    @php
        $firstAvailable = $product->variants->firstWhere('stock', '>', 0);
    @endphp

    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path d="M19 12H5M11 18l-6-6 6-6" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Kembali ke katalog
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr] lg:items-start">
        <div data-reveal="scale" class="product-media aspect-[4/5] lg:sticky lg:top-28">
            @if ($product->image_path)
                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center bg-[#1A1A1D]">
                    <span class="font-heading text-5xl italic text-white/20">ARIA</span>
                </div>
            @endif

            <div class="absolute left-4 top-4 rounded-full bg-black/45 px-3 py-1 text-[10px] uppercase tracking-[0.24em] text-[#F5F5F4] backdrop-blur">
                {{ $product->category ?? 'Koleksi' }}
            </div>
        </div>

        <div data-testid="product-panel" data-reveal class="glass-panel p-6 sm:p-8">
            <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">{{ $product->category ?? 'Koleksi unisex' }}</p>
            <h1 class="editorial-title mt-3 text-4xl sm:text-5xl">{{ $product->name }}</h1>
            <p class="mt-4 text-2xl text-[#FDBA74]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="mt-5 text-sm leading-relaxed text-[#D6D3D1]">
                {{ $product->description ?? 'Produk pakaian unisex dengan bahan nyaman untuk pemakaian harian.' }}
            </p>

            <form method="POST" action="{{ route('cart.store') }}" class="mt-8 space-y-5">
                @csrf

                <fieldset>
                    <legend class="text-xs uppercase tracking-[0.22em] text-[#A8A29E]">Pilih varian</legend>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @forelse ($product->variants as $variant)
                            <label class="flex cursor-pointer items-center justify-between gap-3 rounded-2xl border border-white/15 bg-white/5 px-4 py-3 transition-colors has-[:checked]:border-[#EA580C] has-[:checked]:bg-[#EA580C]/10 has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-40">
                                <span class="flex items-center gap-3">
                                    <input
                                        type="radio"
                                        name="product_variant_id"
                                        value="{{ $variant->id }}"
                                        @checked($variant->id === $firstAvailable?->id)
                                        @disabled($variant->stock < 1)
                                        class="h-3.5 w-3.5 border-white/30 bg-transparent text-[#EA580C] focus:ring-[#EA580C]"
                                    >
                                    <span>
                                        <span class="block text-sm font-medium">{{ $variant->size }} / {{ $variant->color }}</span>
                                        <span class="mt-0.5 block text-[11px] text-[#A8A29E]">
                                            {{ $variant->stock > 0 ? 'Stok '.$variant->stock : 'Habis' }}
                                        </span>
                                    </span>
                                </span>
                                <span class="whitespace-nowrap text-sm text-[#D6D3D1]">Rp {{ number_format($variant->price, 0, ',', '.') }}</span>
                            </label>
                        @empty
                            <p class="text-sm text-[#A8A29E]">Varian belum tersedia.</p>
                        @endforelse
                    </div>
                </fieldset>

                @error('product_variant_id')
                    <p class="text-sm text-[#FCA5A5]" role="alert">{{ $message }}</p>
                @enderror
                @error('quantity')
                    <p class="text-sm text-[#FCA5A5]" role="alert">{{ $message }}</p>
                @enderror

                <div class="flex items-end gap-3">
                    <div class="w-28">
                        <label for="quantity" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Jumlah</label>
                        <input id="quantity" name="quantity" type="number" min="1" max="99" value="{{ old('quantity', 1) }}" class="field-dark">
                    </div>
                    <div class="flex-1">
                        @auth
                            <button type="submit" class="pill w-full border-transparent bg-[#EA580C] px-5 py-3.5 font-semibold text-white hover:bg-[#C2410C]">
                                Tambah ke keranjang
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="pill w-full border-transparent bg-[#EA580C] px-5 py-3.5 font-semibold text-white hover:bg-[#C2410C]">
                                Masuk untuk membeli
                            </a>
                        @endauth
                    </div>
                </div>

                <p class="text-xs leading-relaxed text-[#78716C]">
                    Ongkir flat Rp {{ number_format((int) config('store.shipping_fee'), 0, ',', '.') }}. Pembayaran QRIS sandbox, tanpa uang sungguhan.
                </p>
            </form>

            <div class="mt-8 grid grid-cols-2 gap-3 border-t border-white/10 pt-5 text-xs text-[#A8A29E]">
                <div>
                    <p class="uppercase tracking-[0.18em]">Pengiriman</p>
                    <p class="mt-1 text-[#F5F5F4]">1–3 hari kerja</p>
                </div>
                <div>
                    <p class="uppercase tracking-[0.18em]">Penukaran</p>
                    <p class="mt-1 text-[#F5F5F4]">Hubungi admin</p>
                </div>
            </div>
        </div>
    </div>
</x-store-layout>
