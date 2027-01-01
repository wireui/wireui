<{{ $tag }} {{ $attributes->class([
    'cursor-pointer outline-none outline-hidden inline-flex justify-center items-center group hover:shadow-xs',
    'focus:ring-offset-background-white dark:focus:ring-offset-background-dark',
    'transition-all ease-in-out duration-200 focus:ring-2',
    'disabled:opacity-80 disabled:cursor-not-allowed',
    \Illuminate\Support\Arr::toRecursiveCssClasses($colorClasses),
    'w-full' => $full,
    $roundedClasses,
    $sizeClasses,
]) }}>
    @if ($icon)
        <x-dynamic-component
            :component="WireUi::component('icon')"
            :name="WireUi::icon($icon)"
            :attributes="new \Illuminate\View\ComponentAttributeBag(array_filter(['variant' => $iconVariant]))"
            @class([$iconSizeClasses, 'shrink-0'])
        />
    @elseif (isset($prepend))
        <div {{ $prepend->attributes }}>
            {{ $prepend }}
        </div>
    @endif

    {{ WireUi::text($label ?? $slot) }}

    @if ($rightIcon)
        @php($spinnerRemove = $spinnerRemove->merge([
            'name' => WireUi::icon($rightIcon),
            ...array_filter(['variant' => $iconVariant]),
            'class' => "{$iconSizeClasses} shrink-0",
        ]))
        <x-dynamic-component
            :component="WireUi::component('icon')"
            :attributes="$spinnerRemove"
        />
    @elseif (isset($append))
        <div {{ $append->attributes }} {{ $spinnerRemove }}>
            {{ $append }}
        </div>
    @endif

    @if ($spinner)
        <x-wireui-icon::spinner
            :attributes="$spinner"
            @class([$iconSizeClasses, 'shrink-0 animate-spin'])
        />
    @endif
</{{ $tag }}>

