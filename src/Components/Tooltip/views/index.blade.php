<div
    class="relative inline-block"
    x-data="wireui_tooltip"
    x-props="{{ WireUi::toJs([
        'position' => $position,
        'delay'    => (int) $delay,
    ]) }}"
    x-on:mouseenter="open"
    x-on:mouseleave="close"
    x-on:focusin="open"
    x-on:focusout="close"
    x-on:keydown.escape.window="close"
    {{ $attributes->only('wire:key') }}
>
    <div x-ref="triggerContainer">
        {{ $slot }}
    </div>

    <div
        x-ref="popover"
        role="tooltip"
        wire:key="tooltip"
        x-cloak
        x-show="positionable.state"
        x-transition.opacity.duration.150ms
        style="display: none;"
        {{ $attributes->except('wire:key')->class([
            'absolute z-50 w-max max-w-xs px-2.5 py-1.5 rounded-md shadow-lg',
            'text-xs font-medium text-white bg-secondary-800 dark:bg-secondary-600',
        ]) }}
    >
        {{ WireUi::text($text) }}
    </div>
</div>
