<{{ $tag }} {{ $attributes->class([
    'cursor-pointer outline-none outline-hidden inline-flex justify-center items-center group hover:shadow-xs',
    'transition-all ease-in-out duration-200 focus:ring-2 focus:ring-offset-2',
    'focus:ring-offset-background-white dark:focus:ring-offset-background-dark',
    'disabled:opacity-80 disabled:cursor-not-allowed',
    \Illuminate\Support\Arr::toRecursiveCssClasses($colorClasses),
    $roundedClasses,
    $sizeClasses,
]) }}>
    <div class="shrink-0" {{ $spinnerRemove }}>
        @if ($icon)
            <x-dynamic-component
                :component="WireUi::component('icon')"
                :name="WireUi::icon($icon)"
                :attributes="new \Illuminate\View\ComponentAttributeBag(array_filter(['variant' => $iconVariant]))"
                @class([$iconSizeClasses, 'shrink-0'])
            />
        @else
            {{ WireUi::text($label ?? $slot) }}
        @endif
    </div>

    @if ($spinner)
        <x-wireui-icon::spinner
            :attributes="$spinner"
            @class([$iconSizeClasses, 'shrink-0 animate-spin'])
        />
    @endif
</{{ $tag }}>
