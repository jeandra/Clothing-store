<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'ARIA') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;1,400;1,500;1,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0A0A0B] font-sans text-[#F5F5F4] antialiased selection:bg-[#EA580C] selection:text-white">
    <div class="pointer-events-none fixed inset-0 -z-10 bg-[radial-gradient(circle_at_20%_0%,rgba(234,88,12,0.16),transparent_45%),radial-gradient(circle_at_85%_90%,rgba(255,255,255,0.06),transparent_40%)]"></div>

    <div class="mx-auto flex min-h-screen max-w-[1400px] flex-col px-4 sm:px-6 lg:px-10">
        <header class="flex h-20 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="rounded text-xl font-semibold tracking-[0.28em] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
                ARIA<span class="text-[#EA580C]">.</span>
            </a>
            <a href="{{ route('products.index') }}" class="text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
                Kembali ke katalog
            </a>
        </header>

        <main class="flex flex-1 items-center justify-center py-10">
            <div class="w-full max-w-md">
                <div data-testid="auth-card" class="auth-card glass-panel p-6 sm:p-8">
                    {{ $slot }}
                </div>
                <p class="mt-5 text-center text-xs leading-relaxed text-[#78716C]">
                    Akses akun untuk checkout dan melihat riwayat pesanan.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
