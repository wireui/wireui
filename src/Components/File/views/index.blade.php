<x-dynamic-component
    :component="WireUi::component('text-field')"
    :config="$config"
    :attributes="$wrapper"
    :invalidated="$hasFileErrors() ? true : null"
    :with-error-icon="false"
    padding="none"
    x-data="wireui_file_upload"
    :x-props="WireUi::toJs(['model' => $model])"
    x-on:dragover.prevent="isDragging = true"
    x-on:dragleave="leave"
    x-on:drop.prevent="drop"
    x-on:livewire-upload-start="start"
    x-on:livewire-upload-progress="advance"
    x-on:livewire-upload-finish="finish"
    x-on:livewire-upload-error="finish"
    x-on:livewire-upload-cancel="finish"
>
    @include('wireui-wrapper::components.slots', [
        'except' => ['prepend', 'append', 'after'],
    ])

    <div
        @class([
            'flex flex-col items-center justify-center flex-1 px-4 py-6 m-1.5 gap-2 text-center rounded-md',
            'border-2 border-dashed text-sm transition-colors ease-in-out duration-150',
            'cursor-pointer' => !$disabled && !$readonly,
        ])
        x-bind:class="isDragging
            ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/30'
            : 'border-secondary-200 dark:border-secondary-600'"
    >
        <x-dynamic-component
            :component="WireUi::component('icon')"
            class="w-6 h-6 text-secondary-400 invalidated:text-negative-500"
            :name="WireUi::icon('arrow-up-tray')"
        />

        <span class="text-secondary-500 dark:text-secondary-400 invalidated:text-negative-600">
            {{ $text }}
        </span>

        <div
            class="w-full h-1.5 max-w-xs overflow-hidden rounded-full bg-secondary-200 dark:bg-secondary-600"
            role="progressbar"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-label="{{ __('wireui::messages.loading') }}"
            x-bind:aria-valuenow="progress"
            x-show="isUploading"
            x-cloak
        >
            <div
                class="h-full transition-all rounded-full bg-primary-600"
                x-bind:style="`width: ${progress}%`"
            ></div>
        </div>

        <input {{ $input
            ->except('disabled')
            ->merge(['disabled' => $disabled || $readonly])
            ->class('sr-only') }} type="file" x-ref="input" />
    </div>

    <x-slot:after>
        @if ($hasFileErrors())
            <x-dynamic-component
                :component="WireUi::component('error')"
                :name="$model.'.*'"
                class="block mt-2"
            />
        @endif

        @if ($uploads($__livewire ?? null)->isNotEmpty())
            <ul class="mt-2 space-y-2">
                @foreach ($uploads($__livewire ?? null) as $file)
                    <li
                        class="
                            flex items-center gap-3 p-2 text-sm border rounded-md
                            border-secondary-200 dark:border-secondary-600
                        "
                        wire:key="{{ $model }}.{{ $file->getFilename() }}"
                    >
                        @if ($file->isPreviewable() && str_starts_with($file->getMimeType(), 'image/'))
                            <img
                                class="object-cover w-10 h-10 rounded-sm shrink-0"
                                alt="{{ $file->getClientOriginalName() }}"
                                src="{{ $file->temporaryUrl() }}"
                            />
                        @else
                            <x-dynamic-component
                                :component="WireUi::component('icon')"
                                class="w-10 h-10 p-2 rounded-sm shrink-0 text-secondary-400 bg-secondary-100 dark:bg-secondary-700"
                                :name="WireUi::icon('document')"
                            />
                        @endif

                        <div class="flex-1 w-0">
                            <p class="truncate text-secondary-700 dark:text-secondary-300">{{ $file->getClientOriginalName() }}</p>
                            <p class="text-xs text-secondary-500 dark:text-secondary-400">{{ $fileSize($file) }}</p>
                        </div>

                        @if (!$disabled && !$readonly)
                            <button
                                class="
                                    p-1 rounded-full cursor-pointer shrink-0 text-secondary-400 hover:text-negative-500
                                    focus:outline-none focus:outline-hidden focus:ring-2 focus:ring-secondary-200
                                "
                                aria-label="{{ __('wireui::messages.labels.remove') }} {{ $file->getClientOriginalName() }}"
                                x-on:click="remove(@js($file->getFilename()))"
                                type="button"
                            >
                                <x-dynamic-component
                                    :component="WireUi::component('icon')"
                                    class="w-4 h-4"
                                    :name="WireUi::icon('x-mark')"
                                />
                            </button>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        {{ $after ?? null }}
    </x-slot:after>
</x-dynamic-component>
