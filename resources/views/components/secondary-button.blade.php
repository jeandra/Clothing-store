<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-full border border-white/15 px-4 py-2.5 text-sm font-medium text-[#D6D3D1] transition-colors hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C] disabled:opacity-50']) }}>
    {{ $slot }}
</button>
