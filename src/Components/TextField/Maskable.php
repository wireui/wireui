<?php

namespace WireUi\Components\TextField;

use Illuminate\Contracts\View\View;
use WireUi\Attributes\Process;
use WireUi\Exceptions\WireUiMaskableException;
use WireUi\Traits\Components\InteractsWithWrapper;
use WireUi\View\WireUiComponent;

class Maskable extends WireUiComponent
{
    use InteractsWithWrapper;

    protected array $props = [
        'mask' => null,
        'emit-formatted' => false,
    ];

    protected function exclude(): array
    {
        return ['x-on:blur', 'wire:model'];
    }

    protected function include(): array
    {
        return [
            'cy',
            'id',
            'dusk',
            'wire:',
            'x-on:',
            'readonly',
            'required',
            'autofocus',
            'placeholder',
            'autocomplete',
            'x-bind:disabled',
            'x-bind:readonly',
            'x-bind:required',
        ];
    }

    #[Process()]
    protected function process(): void
    {
        $this->mask ??= $this->getInputMask();
    }

    protected function getInputMask(): array|string
    {
        throw new WireUiMaskableException($this);
    }

    protected function blade(): View
    {
        return view('wireui-text-field::maskable');
    }
}
