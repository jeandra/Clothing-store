@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#FDBA74]/30 bg-[#EA580C]/10 px-4 py-3 text-sm text-[#FDBA74]']) }}>
        {{ $status }}
    </div>
@endif
