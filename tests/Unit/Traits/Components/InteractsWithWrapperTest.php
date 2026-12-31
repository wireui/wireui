<?php

$nativeFields = [
    'input' => ['input', 'input'],
    'password' => ['password', 'input'],
    'number' => ['number', 'input'],
    'textarea' => ['textarea', 'textarea'],
    'native select' => ['native-select', 'select'],
    'checkbox' => ['checkbox', 'input'],
    'radio' => ['radio', 'input'],
    'toggle' => ['toggle', 'input'],
];

$maskedFields = [
    'maskable' => ['maskable mask="##"', 'input'],
    'phone' => ['phone', 'input'],
    'currency' => ['currency', 'input'],
];

test('it should forward livewire actions to the field', function (string $component, string $element) {
    $html = render("<x-{$component} name=\"field\" wire:click=\"open\" wire:change=\"pick\" wire:keydown.enter=\"save\" />");

    expect($this->fieldTag($html, $element))
        ->toContain('wire:click="open"')
        ->toContain('wire:change="pick"')
        ->toContain('wire:keydown.enter="save"');
})->with([...$nativeFields, ...$maskedFields]);

test('it should keep the wire key only on the root element', function (string $component, string $element) {
    $html = render("<x-{$component} name=\"field\" wire:key=\"field-1\" />");

    expect(substr_count($html, 'wire:key="field-1"'))->toBe(1)
        ->and($this->fieldTag($html, $element))->not->toContain('wire:key');
})->with([...$nativeFields, ...$maskedFields]);

test('it should forward the wire model to native fields', function (string $component, string $element) {
    $html = render("<x-{$component} wire:model.live=\"field\" />");

    expect($this->fieldTag($html, $element))->toContain('wire:model.live="field"');
})->with($nativeFields);

test('it should not forward the wire model to masked fields', function (string $component, string $element) {
    $html = render("<x-{$component} wire:model.live=\"field\" />");

    expect($this->fieldTag($html, $element))->not->toContain('wire:model');
})->with($maskedFields);

test('it should forward autofocus to the field', function (string $component, string $element) {
    $html = render("<x-{$component} name=\"field\" autofocus />");

    expect($this->fieldTag($html, $element))->toContain('autofocus="autofocus"');
})->with([...$nativeFields, ...$maskedFields]);

test('it should forward bound states to the field', function (string $component, string $element) {
    $html = render("<x-{$component} name=\"field\" x-bind:disabled=\"locked\" x-bind:readonly=\"locked\" x-bind:required=\"!locked\" />");

    expect($this->fieldTag($html, $element))
        ->toContain('x-bind:disabled="locked"')
        ->toContain('x-bind:readonly="locked"')
        ->toContain('x-bind:required="!locked"');
})->with([...$nativeFields, ...$maskedFields]);

test('it should forward the file attributes to the input', function () {
    $html = render('<x-input type="file" name="photos[]" accept="image/*" multiple />');

    expect($this->fieldTag($html, 'input'))
        ->toContain('accept="image/*"')
        ->toContain('multiple="multiple"');
});

test('it should forward the alpine mask to the input', function (string $mask) {
    $html = render("<x-input name=\"date\" {$mask}=\"99/99\" />");

    expect($this->fieldTag($html, 'input'))->toContain("{$mask}=\"99/99\"");
})->with(['x-mask', 'x-mask:dynamic']);
