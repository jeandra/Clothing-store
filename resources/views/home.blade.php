<x-store-layout title="ARIA — Editorial Essentials" :flush="true" :overlay="true">
    @php
        $spotlight = $featured->first();
        $sizes = $spotlight ? $spotlight->variants->pluck('size')->unique()->values() : collect();
        $colors = $spotlight ? $spotlight->variants->pluck('color')->unique()->values() : collect();
        $available = $spotlight?->variants->firstWhere('stock', '>', 0);
    @endphp

    <section class="relative isolate min-h-[100svh] overflow-hidden">
        <img
            src="{{ asset('images/store/hero-orange.jpg') }}"
            alt="Model memakai hoodie oranye oversized di studio"
            class="hero-zoom absolute inset-0 -z-20 h-full w-full object-cover object-[56%_18%]"
        >
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-[#0A0A0B]/75 via-[#0A0A0B]/25 to-[#0A0A0B]"></div>

        <div class="mx-auto flex min-h-[100svh] max-w-[1400px] flex-col justify-end px-4 pb-8 pt-32 sm:px-6 lg:justify-center lg:px-10 lg:pb-20">
            <div data-testid="hero-panel" data-reveal class="glass-panel grid gap-8 p-6 sm:p-8 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:p-10">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.38em] text-[#FDBA74]">Koleksi 2026 · Unisex</p>
                    <h1 class="editorial-title mt-4 text-[2.15rem] sm:text-6xl lg:text-7xl">
                        Potongan tegas.<br>
                        <span class="font-heading font-normal italic text-[#FDBA74]">Gerak bebas.</span>
                    </h1>
                    <p class="mt-5 max-w-md text-sm leading-relaxed text-[#D6D3D1] sm:text-base">
                        Siluet longgar, warna netral, dan satu aksen oranye. Dibuat untuk dipakai berulang, bukan disimpan di lemari.
                    </p>
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ route('products.index') }}" class="pill border-transparent bg-[#EA580C] px-6 py-3 font-medium text-white hover:bg-[#C2410C]">
                            Lihat koleksi
                        </a>
                        <a href="#new-arrivals" class="pill px-5 py-3 text-[#F5F5F4] hover:bg-white/10">
                            New arrivals
                        </a>
                    </div>
                    <dl class="mt-8 grid max-w-md grid-cols-3 gap-4 border-t border-white/10 pt-5 text-[11px] uppercase tracking-[0.18em] text-[#A8A29E]">
                        <div class="min-w-0">
                            <dt>Bahan</dt>
                            <dd class="mt-1.5 text-sm normal-case tracking-normal text-[#F5F5F4]">Cotton fleece</dd>
                        </div>
                        <div class="min-w-0">
                            <dt>Fit</dt>
                            <dd class="mt-1.5 text-sm normal-case tracking-normal text-[#F5F5F4]">Oversized</dd>
                        </div>
                        <div class="min-w-0">
                            <dt>Kirim</dt>
                            <dd class="mt-1.5 text-sm normal-case tracking-normal text-[#F5F5F4]">Seluruh Indonesia</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    @if ($spotlight)
                        <article class="rounded-[24px] border border-white/15 bg-[#0A0A0B]/55 p-4 backdrop-blur-md sm:p-5">
                            <div class="flex gap-4">
                                <div class="product-media aspect-[4/5] w-28 shrink-0 sm:w-36">
                                    @if ($spotlight->image_path)
                                        <img src="{{ asset($spotlight->image_path) }}" alt="{{ $spotlight->name }}" class="h-full w-full object-cover">
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[10px] uppercase tracking-[0.28em] text-[#A8A29E]">{{ $spotlight->category ?? 'Koleksi' }}</p>
                                    <h2 class="mt-1 text-xl font-medium leading-tight">{{ $spotlight->name }}</h2>
                                    <p class="mt-2 text-lg text-[#FDBA74]">Rp {{ number_format($spotlight->price, 0, ',', '.') }}</p>
                                    <div class="mt-3 flex flex-wrap gap-1.5" aria-label="Ukuran tersedia">
                                        @foreach ($sizes as $size)
                                            <span class="rounded-full border border-white/15 px-2.5 py-1 text-[11px] text-[#D6D3D1]">{{ $size }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            @if ($available)
                                <form method="POST" action="{{ route('cart.store') }}" class="mt-4 flex gap-2">
                                    @csrf
                                    <input type="hidden" name="product_variant_id" value="{{ $available->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="pill flex-1 border-transparent bg-white px-4 py-3 font-medium text-[#0A0A0B] hover:bg-[#FDBA74]">
                                        + Tambah ke keranjang
                                    </button>
                                    <a href="{{ route('products.show', $spotlight) }}" class="pill px-4" aria-label="Lihat detail {{ $spotlight->name }}">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </a>
                                </form>
                            @else
                                <p class="mt-4 rounded-xl border border-white/10 px-4 py-3 text-xs text-[#A8A29E]">Stok sedang habis.</p>
                            @endif

                            <div class="mt-4 flex items-center justify-between text-[11px] text-[#A8A29E]">
                                <span>Editor's pick</span>
                                <span>{{ $colors->take(3)->implode(' · ') }}</span>
                            </div>
                        </article>
                    @else
                        <div class="rounded-[24px] border border-white/15 bg-[#0A0A0B]/55 p-6 text-sm text-[#D6D3D1] backdrop-blur-md">
                            Koleksi baru segera hadir. Sementara itu, lihat katalog kami.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-white/10 bg-[#121214]">
        <div class="mx-auto flex max-w-[1400px] gap-8 overflow-x-auto px-4 py-4 text-[10px] uppercase tracking-[0.32em] text-[#A8A29E] sm:px-6 lg:px-10">
            <span class="whitespace-nowrap">Unisex silhouettes</span>
            <span class="whitespace-nowrap">Local craft</span>
            <span class="whitespace-nowrap">QRIS sandbox</span>
            <span class="whitespace-nowrap">Flat shipping</span>
            <span class="whitespace-nowrap">No seasonal waste</span>
        </div>
    </section>

    <section id="new-arrivals" class="mx-auto max-w-[1400px] px-4 py-16 sm:px-6 lg:px-10">
        <div data-reveal class="flex items-end justify-between gap-4">
            <div>
                <p class="text-[11px] uppercase tracking-[0.38em] text-[#FDBA74]">New arrivals</p>
                <h2 class="editorial-title mt-3 text-3xl sm:text-5xl">
                    Dipotong untuk <span class="font-heading italic text-[#FDBA74]">bergerak.</span>
                </h2>
            </div>
            <a href="{{ route('products.index') }}" class="pill hidden shrink-0 sm:inline-flex">Semua produk</a>
        </div>

        @if ($featured->isNotEmpty())
            <div data-reveal-group class="mt-8 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach ($featured as $product)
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
                        </div>
                        <div class="mt-3 flex items-start justify-between gap-3">
                            <h3 class="line-clamp-2 min-h-[2.5rem] min-w-0 text-sm font-medium leading-snug">{{ $product->name }}</h3>
                            <p class="shrink-0 whitespace-nowrap pt-0.5 text-sm text-[#FDBA74]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <p class="mt-8 rounded-2xl border border-white/10 bg-white/5 p-6 text-sm text-[#A8A29E]">Belum ada produk aktif.</p>
        @endif

        <a href="{{ route('products.index') }}" class="pill mt-8 w-full sm:hidden">Semua produk</a>
    </section>

    <section class="mx-auto max-w-[1400px] px-4 pb-20 sm:px-6 lg:px-10">
        <div data-reveal class="glass-panel grid gap-8 p-8 lg:grid-cols-2 lg:items-end lg:p-12">
            <h2 class="editorial-title text-3xl sm:text-5xl">
                Satu lemari.<br>
                <span class="font-heading font-normal italic text-[#FDBA74]">Banyak versi.</span>
            </h2>
            <div class="lg:justify-self-end">
                <p class="max-w-md text-sm leading-relaxed text-[#D6D3D1]">
                    Setiap potongan dibuat untuk dipadupadankan tanpa banyak berpikir. Pilih varian, checkout, lalu bayar dengan QRIS sandbox.
                </p>
                <a href="{{ route('products.index') }}" class="pill mt-6 border-transparent bg-[#EA580C] px-6 py-3 font-medium text-white hover:bg-[#C2410C]">
                    Mulai belanja
                </a>
            </div>
        </div>
    </section>
</x-store-layout>
