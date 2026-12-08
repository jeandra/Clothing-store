<section>
    <header>
        <h2 class="font-heading text-xl italic text-[#FDBA74]">
            {{ __('Informasi profil') }}
        </h2>

        <p class="mt-1 text-sm text-[#A8A29E]">
            {{ __("Perbarui nama dan alamat email akunmu.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nama')" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-sm text-[#D6D3D1]">
                        {{ __('Email belum terverifikasi.') }}

                        <button form="send-verification" class="rounded text-sm text-[#FDBA74] underline transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C]">
                            {{ __('Klik untuk kirim ulang email verifikasi.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-[#FDBA74]">
                            {{ __('Tautan verifikasi baru sudah dikirim.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Simpan') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-[#A8A29E]"
                >{{ __('Tersimpan.') }}</p>
            @endif
        </div>
    </form>
</section>
