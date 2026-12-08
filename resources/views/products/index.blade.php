<x-store-layout title="Katalog · ARIA">
    <section data-reveal class="flex flex-col gap-6 border-b border-white/10 pb-8 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-[11px] uppercase tracking-[0.38em] text-[#FDBA74]">Katalog</p>
            <h1 class="editorial-title mt-3 text-4xl sm:text-6xl">Semua produk</h1>
        </div>
        <p class="max-w-sm text-sm leading-relaxed text-[#A8A29E] md:text-right">
            Potongan unisex dengan warna netral. Filter berdasarkan ukuran atau warna untuk menemukan siluet yang pas.
        </p>
    </section>

    <form method="GET" action="{{ route('products.index') }}" data-reveal class="mt-6 grid gap-4 rounded-[24px] border border-white/10 bg-[#121214] p-4 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_auto] lg:items-end">
        <div>
            <label for="q" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Cari produk</label>
            <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Kaos, kemeja, jaket..."
                class="field-dark">
        </div>
        <div>
            <label for="size" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Ukuran</label>
            <select id="size" name="size" class="field-dark">
                <option value="">Semua</option>
                @foreach ($sizes as $size)
                    <option value="{{ $size }}" @selected(request('size') === $size)>{{ $size }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="color" class="mb-1.5 block text-xs uppercase tracking-[0.2em] text-[#A8A29E]">Warna</label>
            <select id="color" name="color" class="field-dark">
                <option value="">Semua</option>
                @foreach ($colors as $color)
                    <option value="{{ $color }}" @selected(request('color') === $color)>{{ $color }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="pill w-full border-transparent bg-[#EA580C] px-5 py-3 font-medium text-white hover:bg-[#C2410C] lg:w-auto">
                Terapkan
            </button>
        </div>
    </form>

    @if ($products->isEmpty())
        <div class="mt-8 rounded-[24px] border border-white/10 bg-white/5 p-10 text-center" data-reveal>
            <p class="font-heading text-2xl italic text-[#FDBA74]">Belum ada yang cocok.</p>
            <p class="mt-2 text-sm text-[#A8A29E]">Coba hapus filter atau cari kata kunci lain.</p>
            <a href="{{ route('products.index') }}" class="pill mt-5">Reset filter</a>
        </div>
    @else
        <div data-testid="catalog-grid" data-reveal-group class="mt-8 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
            @foreach ($products as $product)
                <a href="{{ route('products.show', $product) }}" data-reveal class="product-card group rounded-[22px] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C] focus-visible:ring-offset-4 focus-visible:ring-offset-[#0A0A0B]">
                    <div class="product-media aspect-[4/5]">
                        @if ($product->image_path)
                            <img
                                src="{{ asset($product->image_path) }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 motion-safe:group-hover:scale-105"
                            >
                        @else
                            <div data-testid="image-placeholder" class="flex h-full w-full items-center justify-center bg-[#1A1A1D]">
                                <span class="font-heading text-3xl italic text-white/25">ARIA</span>
                            </div>
                        @endif

                        <span class="absolute left-3 top-3 rounded-full bg-black/45 px-3 py-1 text-[10px] uppercase tracking-[0.2em] text-[#F5F5F4] backdrop-blur">
                            {{ $product->category ?? 'Koleksi' }}
                        </span>
                        <span class="absolute inset-x-3 bottom-3 translate-y-2 rounded-full bg-[#0A0A0B]/80 px-4 py-2 text-center text-xs font-medium text-[#F5F5F4] opacity-0 backdrop-blur transition-all duration-300 motion-safe:group-hover:translate-y-0 motion-safe:group-hover:opacity-100">
                            Lihat produk
                        </span>
                    </div>
                    <div class="mt-3 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="line-clamp-2 min-h-[2.5rem] text-sm font-medium leading-snug">{{ $product->name }}</h2>
                            <p class="mt-1 text-[11px] uppercase tracking-[0.16em] text-[#78716C]">{{ $product->variants->count() }} varian</p>
                        </div>
                        <p class="shrink-0 whitespace-nowrap pt-0.5 text-sm text-[#FDBA74]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10 [&_a]:rounded-full [&_a]:border [&_a]:border-white/10 [&_a]:px-4 [&_a]:py-2 [&_a]:text-sm [&_a]:text-[#D6D3D1] [&_a:hover]:bg-white/10 [&_span]:text-[#A8A29E]">
            {{ $products->links() }}
        </div>
    @endif
</x-store-layout>
