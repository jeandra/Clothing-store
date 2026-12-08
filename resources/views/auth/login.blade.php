<x-guest-layout>
    <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">Akun</p>
    <h1 class="editorial-title mt-3 text-3xl">Masuk ke <span class="font-heading italic text-[#FDBA74]">ARIA.</span></h1>
    <p class="mt-2 text-sm text-[#A8A29E]">Lanjutkan checkout dan lihat riwayat pesananmu.</p>

    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4 flex items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 text-sm text-[#D6D3D1]">
                <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-white/25 bg-white/5 text-[#EA580C] focus:ring-[#EA580C]" name="remember">
                <span>{{ __('Ingat saya') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-[#A8A29E] transition-colors hover:text-[#FDBA74] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <x-primary-button class="mt-6 w-full">
            {{ __('Masuk') }}
        </x-primary-button>

        <p class="mt-5 text-center text-sm text-[#A8A29E]">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-[#FDBA74] transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">Daftar</a>
        </p>
    </form>
</x-guest-layout>
