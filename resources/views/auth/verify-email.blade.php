<x-guest-layout>
    <p class="text-[11px] uppercase tracking-[0.32em] text-[#FDBA74]">Verifikasi</p>
    <h1 class="editorial-title mt-3 text-3xl">Cek <span class="font-heading italic text-[#FDBA74]">emailmu.</span></h1>
    <p class="mt-2 text-sm leading-relaxed text-[#A8A29E]">
        {{ __('Kami mengirim tautan verifikasi ke emailmu. Klik tautan itu untuk mengaktifkan akun.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 rounded-2xl border border-[#FDBA74]/30 bg-[#EA580C]/10 px-4 py-3 text-sm text-[#FDBA74]">
            {{ __('Tautan verifikasi baru sudah dikirim.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full">
                {{ __('Kirim ulang tautan') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-secondary-button class="w-full">
                {{ __('Keluar') }}
            </x-secondary-button>
        </form>
    </div>
</x-guest-layout>
