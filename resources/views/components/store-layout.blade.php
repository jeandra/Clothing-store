@props(['title' => null, 'flush' => false, 'overlay' => false])

<x-layouts.store :title="$title" :flush="$flush" :overlay="$overlay">
    {{ $slot }}
</x-layouts.store>
