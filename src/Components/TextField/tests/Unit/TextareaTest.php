<?php

namespace WireUi\Components\TextField\tests\Unit;

use WireUi\Components\TextField\Textarea;
use WireUi\Components\Wrapper\WireUi\Color;
use WireUi\Components\Wrapper\WireUi\Rounded;
use WireUi\WireUi\Shadow;

beforeEach(function () {
    $this->component = (new Textarea)->withName('textarea');
});

test('it should have array properties', function () {
    $packs = $this->invokeProperty($this->component, 'packs');

    expect($packs)->toBe([]);

    $props = $this->invokeProperty($this->component, 'props');

    expect($props)->toBe([
        'cols' => 'auto',
        'rows' => 4,
    ]);
});

test('it should have properties in component', function () {
    $this->runWireUiComponent($this->component);

    expect($this->component)->toHaveProperties([
        // Props
        'cols',
        'rows',
    ]);

    expect($this->component->rows)->toBe(4);
    expect($this->component->cols)->toBe('auto');
});

test('it should set random color in component', function () {
    $pack = $this->getRandomPack(Color::class);

    $this->setAttributes($this->component, [
        'color' => $color = data_get($pack, 'key'),
    ]);

    $this->runWireUiComponent($this->component);

    $class = data_get($pack, 'class');

    expect('<x-textarea :$color />')
        ->render(compact('color'))
        ->toContain(data_get($class, 'input'));
});

test('it should set random shadow in component', function () {
    $pack = $this->getRandomPack(Shadow::class);

    $this->setAttributes($this->component, [
        'shadow' => $shadow = data_get($pack, 'key'),
    ]);

    $this->runWireUiComponent($this->component);

    expect('<x-textarea :$shadow />')
        ->render(compact('shadow'))
        ->toContain(data_get($pack, 'class'));
});

test('it should set random rounded in component', function () {
    $pack = $this->getRandomPack(Rounded::class);

    $this->setAttributes($this->component, [
        'rounded' => $rounded = data_get($pack, 'key'),
    ]);

    $this->runWireUiComponent($this->component);

    $class = data_get($pack, 'class');

    expect('<x-textarea :$rounded />')
        ->render(compact('rounded'))
        ->toContain(data_get($class, 'input'));
});

test('it should allow scrolling and resizing a readonly textarea', function () {
    $html = render('<x-textarea name="notes" readonly />');

    expect($this->fieldTag($html, 'textarea'))->toContain('pointer-events-auto select-text');
});

test('it should not override the pointer events of other textareas', function (string $attributes) {
    $html = render("<x-textarea name=\"notes\" {$attributes} />");

    expect($html)->not->toContain('pointer-events-auto');
})->with([
    'editable' => [''],
    'disabled' => ['disabled'],
    'disabled and readonly' => ['disabled readonly'],
]);
