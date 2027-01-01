<?php

namespace WireUi\Components\Tooltip\tests\Unit;

use WireUi\Components\Tooltip\Index;

beforeEach(function () {
    $this->component = (new Index)->withName('tooltip');
});

test('it should have properties in component', function () {
    $this->runWireUiComponent($this->component);

    expect($this->component)->toHaveProperties([
        'text',
        'delay',
        'position',
    ]);

    expect($this->component->position)->toBe('top');
    expect($this->component->delay)->toBe(0);
});

test('it should show the text and the trigger', function () {
    expect('<x-tooltip :$text><button>Save</button></x-tooltip>')
        ->render(['text' => "Aujourd'hui <b>"])
        ->toContain('role="tooltip"')
        ->toContain('Aujourd&#039;hui &lt;b&gt;')
        ->toContain('<button>Save</button>');
});

test('it should accept markup in the text slot', function () {
    expect('<x-tooltip><x-slot:text><b>Help</b></x-slot:text> Trigger</x-tooltip>')
        ->render()
        ->toContain('<b>Help</b>');
});

test('it should pass the position and the delay to the script', function (string $position) {
    expect('<x-tooltip text="Help" :$position delay="500" />')
        ->render(compact('position'))
        ->toContain("x-props=\"{position:&#039;{$position}&#039;,delay:500,}\"");
})->with(['top', 'bottom', 'left', 'right', 'top-start', 'bottom-end']);

test('it should add the custom classes to the tooltip', function () {
    expect('<x-tooltip text="Help" class="max-w-md" />')->render()->toMatch('/role="tooltip"[^>]*class="[^"]*max-w-md/s');
});

test('it should keep the same element when livewire renders again', function () {
    expect('<x-tooltip text="Help" />')->render()->toMatch('/role="tooltip"[^>]*wire:key="tooltip"/s');
});
