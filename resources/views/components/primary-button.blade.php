<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full border border-transparent bg-[#EA580C] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#C2410C] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EA580C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0B] disabled:opacity-50']) }}>
    {{ $slot }}
</button>
