<span {{ $attributes->class([
    'outline-none outline-hidden inline-flex justify-center items-center group',
    $roundedClasses,
    $colorClasses,
    $sizeClasses,
]) }}>
    @if ($icon)
        <x-dynamic-component
            :component="WireUi::component('icon')"
            :name="WireUi::icon($icon)"
            @class([$iconSizeClasses, 'shrink-0'])
        />
    @else
        {{ WireUi::text($label ?? $slot) }}
    @endif
</span>
