<{{ $tag }} {{ $attributes->class([
    'font-semibold text-center inline-block',
    $underlineClasses,
    $colorClasses,
    $sizeClasses,
]) }}>
    {{ WireUi::text($label ?? $slot) }}
</{{ $tag }}>
