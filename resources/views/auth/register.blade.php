<x-guest-layout>
    <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">Akun baru</p>
    <h1 class="editorial-title mt-3 text-3xl">Buat akun <span class="font-heading italic text-[#FDBA74]">ARIA.</span></h1>
    <p class="mt-2 text-sm text-[#A8A29E]">Satu akun untuk checkout dan melacak pesanan.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nama')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="mt-6 w-full">
            {{ __('Daftar') }}
        </x-primary-button>

        <p class="mt-5 text-center text-sm text-[#A8A29E]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-[#FDBA74] transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">Masuk</a>
        </p>
    </form>
</x-guest-layout>
