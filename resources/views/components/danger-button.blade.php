<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full border border-[#DC2626]/50 px-4 py-2.5 text-sm font-semibold text-[#FCA5A5] transition-colors hover:bg-[#DC2626]/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#DC2626]']) }}>
    {{ $slot }}
</button>
