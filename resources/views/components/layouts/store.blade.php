<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'ARIA — Editorial Essentials' }}</title>
    <script>document.documentElement.classList.add('reveal-ready');</script>
    <noscript><style>html.reveal-ready [data-reveal]{opacity:1!important;translate:0 0!important;scale:1!important}</style></noscript>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;1,400;1,500;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0A0A0B] font-sans text-[#F5F5F4] antialiased selection:bg-[#EA580C] selection:text-white">
    @php
        $cartCount = auth()->check() ? (auth()->user()->cart?->items()->sum('quantity') ?? 0) : 0;
        $navLink = 'rounded-full px-4 py-2 text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]';
    @endphp

    <header data-header @class([
        'z-50' => true,
        'absolute inset-x-0 top-0' => $overlay,
        'sticky top-0 border-b border-white/10 bg-[#0A0A0B]/85 backdrop-blur-xl' => ! $overlay,
    ])>
        <div class="mx-auto max-w-[1400px] px-4 sm:px-6 lg:px-10">
            <div class="flex h-20 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="rounded text-xl font-semibold tracking-[0.28em] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
                    ARIA<span class="text-[#EA580C]">.</span>
                </a>

                <nav class="hidden items-center gap-1 rounded-full border border-white/10 bg-black/25 p-1 backdrop-blur-xl md:flex" aria-label="Navigasi utama">
                    <a href="{{ route('products.index') }}" @class([$navLink, 'bg-white text-[#0A0A0B]' => request()->routeIs('products.*'), 'text-[#D6D3D1] hover:bg-white/10' => ! request()->routeIs('products.*')])>Katalog</a>
                    @auth
                        <a href="{{ route('orders.index') }}" @class([$navLink, 'bg-white text-[#0A0A0B]' => request()->routeIs('orders.*'), 'text-[#D6D3D1] hover:bg-white/10' => ! request()->routeIs('orders.*')])>Pesanan</a>
                        @if (auth()->user()->role === 'admin')
                            <a href="{{ route('admin.products.index') }}" @class([$navLink, 'bg-white text-[#0A0A0B]' => request()->routeIs('admin.*'), 'text-[#D6D3D1] hover:bg-white/10' => ! request()->routeIs('admin.*')])>Admin</a>
                        @endif
                    @endauth
                </nav>

                <div class="flex items-center gap-2 text-sm">
                    @auth
                        <a href="{{ route('cart.index') }}" class="pill relative px-4 py-2 text-[#F5F5F4] hover:bg-white/10" aria-label="Keranjang, {{ $cartCount }} item">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path d="M6 8h12l-1 12H7L6 8Z" stroke-linejoin="round" />
                                <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke-linecap="round" />
                            </svg>
                            <span class="hidden sm:inline">Keranjang</span>
                            @if ($cartCount > 0)
                                <span class="inline-flex min-w-5 justify-center rounded-full bg-[#EA580C] px-1.5 py-0.5 text-[11px] font-semibold text-white">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="pill px-4 py-2 text-[#D6D3D1] hover:bg-white/10">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="pill px-4 py-2 text-[#F5F5F4] hover:bg-white/10">Masuk</a>
                        <a href="{{ route('register') }}" class="pill border-transparent bg-[#EA580C] px-4 py-2 font-medium text-white hover:bg-[#C2410C]">Daftar</a>
                    @endauth
                </div>
            </div>

            <nav class="flex items-center gap-2 overflow-x-auto pb-3 text-sm md:hidden" aria-label="Navigasi ponsel">
                <a href="{{ route('products.index') }}" @class([$navLink, 'bg-white text-[#0A0A0B]' => request()->routeIs('products.*'), 'text-[#D6D3D1] hover:bg-white/10' => ! request()->routeIs('products.*')])>Katalog</a>
                @auth
                    <a href="{{ route('orders.index') }}" @class([$navLink, 'bg-white text-[#0A0A0B]' => request()->routeIs('orders.*'), 'text-[#D6D3D1] hover:bg-white/10' => ! request()->routeIs('orders.*')])>Pesanan</a>
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.products.index') }}" @class([$navLink, 'bg-white text-[#0A0A0B]' => request()->routeIs('admin.*'), 'text-[#D6D3D1] hover:bg-white/10' => ! request()->routeIs('admin.*')])>Admin</a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="mx-auto max-w-[1400px] px-4 pt-4 sm:px-6 lg:px-10" role="status">
            <div class="rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-[#F5F5F4]">{{ session('status') }}</div>
        </div>
    @endif

    <main @class([
        'mx-auto max-w-[1400px] px-4 py-10 sm:px-6 lg:px-10' => ! $flush,
    ])>
        {{ $slot }}
    </main>

    <footer class="mt-16 border-t border-white/10 bg-[#0A0A0B]">
        <div class="mx-auto max-w-[1400px] px-4 py-10 sm:px-6 lg:px-10">
            <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-2xl font-semibold tracking-[0.28em]">ARIA<span class="text-[#EA580C]">.</span></p>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-[#A8A29E]">
                        Pakaian unisex dengan potongan tegas dan bahan yang nyaman dipakai setiap hari.
                    </p>
                </div>
                <div class="flex flex-wrap gap-x-8 gap-y-3 text-sm text-[#D6D3D1]">
                    <a href="{{ route('products.index') }}" class="hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">Katalog</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">Pesanan</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">Masuk</a>
                    @endauth
                    <span class="text-[#78716C]">Midtrans Sandbox · Demo</span>
                </div>
            </div>
            <p class="mt-8 border-t border-white/5 pt-6 text-xs text-[#78716C]">
                © {{ date('Y') }} ARIA Store. Demo toko pakaian dengan pembayaran QRIS sandbox. Tidak memproses uang sungguhan.
            </p>
        </div>
    </footer>
</body>
</html>
