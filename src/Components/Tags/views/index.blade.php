<x-dynamic-component
    :component="WireUi::component('text-field')"
    :config="$config"
    :attributes="$wrapper"
    x-data="wireui_tags"
    :x-props="WireUi::toJs([
        'max'         => is_null($max) ? null : (int) $max,
        'locked'      => $readonly || $disabled,
        'wireModel'   => WireUi::wireModel(isset($__livewire) ? $this : null, $attributes),
        'alpineModel' => WireUi::alpineModel($attributes),
    ])"
>
    @include('wireui-wrapper::components.slots')

    <div class="hidden" hidden>
        <x-wireui-wrapper::hidden
            :name="$name"
            :value="$value"
            x-ref="rawInput"
            x-bind:value="rawValue"
        />
    </div>

    <div class="flex flex-wrap items-center flex-1 w-0 gap-1">
        <template x-for="(tag, index) in tags" :key="`${index}.${tag}`">
            <span class="
                inline-flex items-center max-w-full py-0.5 px-2 gap-x-1 rounded-full text-xs font-medium
                border border-secondary-200 shadow-sm bg-secondary-100 text-secondary-700
                dark:bg-secondary-700 dark:text-secondary-400 dark:border-none
            ">
                <span class="truncate" x-text="tag"></span>

                @if (!$readonly && !$disabled)
                    <button
                        class="cursor-pointer shrink-0 text-secondary-400 hover:text-secondary-500 focus:text-negative-500 outline-none outline-hidden"
                        x-bind:aria-label="`{{ __('wireui::messages.labels.remove') }} ${tag}`"
                        x-on:click.stop.prevent="remove(index)"
                        type="button"
                    >
                        <x-dynamic-component
                            :component="WireUi::component('icon')"
                            class="w-3 h-3"
                            :name="WireUi::icon('x-mark')"
                        />
                    </button>
                @endif
            </span>
        </template>

        <x-wireui-wrapper::element
            x-ref="input"
            :attributes="$input->class('flex-1 min-w-24')"
            x-bind:readonly="isFull || {{ $readonly ? 'true' : 'false' }}"
            x-on:input="addCompleted"
            x-on:keydown.enter="addTyped"
            x-on:keydown.backspace="removeLast"
            x-on:paste="paste"
            x-on:blur="addPending"
        />
    </div>
</x-dynamic-component>
