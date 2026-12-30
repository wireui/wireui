<?php

namespace Tests\Browser\Select;

class OptionEscapingComponent extends \Livewire\Component
{
    public $model = 1;

    public array $options = [
        [
            'label' => '<img src=x onerror="window.injected = true">',
            'value' => 1,
            'description' => '<img src=y onerror="window.injected = true">',
        ],
        ['label' => 'Safe Option', 'value' => 2, 'html' => '<img src=z onerror="window.injected = true">'],
    ];

    public function render()
    {
        return <<<'BLADE'
        <div>
            <x-select
                wire:model.live="model"
                label="Single Select"
                :options="$options"
                option-label="label"
                option-value="value"
            />
        </div>
        BLADE;
    }
}
