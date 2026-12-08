<x-store-layout title="Profil · ARIA">
    <section class="border-b border-white/10 pb-8">
        <p class="text-[11px] uppercase tracking-[0.38em] text-[#FDBA74]">Akun</p>
        <h1 class="editorial-title mt-3 text-4xl sm:text-5xl">Profil saya</h1>
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-2 lg:items-start">
        <div class="rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="space-y-6">
            <div class="rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-8">
                @include('profile.partials.update-password-form')
            </div>

            <div class="rounded-[22px] border border-white/10 bg-[#121214] p-5 sm:p-8">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-store-layout>
