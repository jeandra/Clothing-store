@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'field-dark mt-2 block']) }}>
