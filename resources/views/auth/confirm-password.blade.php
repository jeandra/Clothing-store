<x-guest-layout>
    <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">Area aman</p>
    <h1 class="editorial-title mt-3 text-3xl">Konfirmasi <span class="font-heading italic text-[#FDBA74]">password.</span></h1>
    <p class="mt-2 text-sm leading-relaxed text-[#A8A29E]">
        {{ __('Masukkan password sekali lagi sebelum melanjutkan.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="mt-6 w-full">
            {{ __('Konfirmasi') }}
        </x-primary-button>
    </form>
</x-guest-layout>
