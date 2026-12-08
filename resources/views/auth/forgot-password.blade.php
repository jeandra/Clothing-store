<x-guest-layout>
    <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">Reset akses</p>
    <h1 class="editorial-title mt-3 text-3xl">Lupa <span class="font-heading italic text-[#FDBA74]">password?</span></h1>
    <p class="mt-2 text-sm leading-relaxed text-[#A8A29E]">
        {{ __('Masukkan email akunmu. Kami kirim tautan untuk membuat password baru.') }}
    </p>

    <x-auth-session-status class="mt-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="mt-6 w-full">
            {{ __('Kirim tautan reset') }}
        </x-primary-button>

        <p class="mt-5 text-center text-sm text-[#A8A29E]">
            <a href="{{ route('login') }}" class="text-[#FDBA74] transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">Kembali ke halaman masuk</a>
        </p>
    </form>
</x-guest-layout>
