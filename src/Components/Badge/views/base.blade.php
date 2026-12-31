<span {{ $attributes->class([
    'outline-none outline-hidden inline-flex justify-center items-center group',
    'w-full' => $full,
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
    @elseif (isset($prepend))
        <div {{ $prepend->attributes }}>
            {{ $prepend }}
        </div>
    @endif

    {{ WireUi::text($label ?? $slot) }}

    @if ($rightIcon)
        <x-dynamic-component
            :component="WireUi::component('icon')"
            :name="WireUi::icon($rightIcon)"
            @class([$iconSizeClasses, 'shrink-0'])
        />
    @elseif (isset($append))
        <div {{ $append->attributes }}>
            {{ $append }}
        </div>
    @endif
</span>
