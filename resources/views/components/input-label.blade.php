@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs uppercase tracking-[0.2em] text-[#A8A29E]']) }}>
    {{ $value ?? $slot }}
</label>
