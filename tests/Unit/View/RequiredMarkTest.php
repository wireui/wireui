<?php

$fields = [
    'input', 'password', 'number', 'textarea', 'maskable mask="##"', 'currency', 'phone', 'select', 'native-select',
    'datetime-picker', 'time-picker', 'color-picker', 'checkbox', 'radio', 'toggle',
];

test('it should show the mark of the config in required fields', function (string $field) {
    config()->set('wireui.style.required-mark', '*');

    expect($this->requiredMark(render("<x-{$field} name=\"field\" label=\"Label\" required />")))->toBe('*')
        ->and($this->requiredMark(render("<x-{$field} name=\"field\" label=\"Label\" />")))->toBeNull()
        ->and($this->requiredMark(render("<x-{$field} name=\"field\" required />")))->toBeNull();
})->with($fields);

test('it should not show a mark by default', function (string $field) {
    expect($this->requiredMark(render("<x-{$field} name=\"field\" label=\"Label\" required />")))->toBeNull();
})->with($fields);

test('it should set the mark of a single field', function (string $field) {
    $html = render("<x-{$field} name=\"field\" label=\"Label\" required required-mark=\"(required)\" />");

    expect($this->requiredMark($html))->toBe('(required)')
        ->and($html)->not->toContain('required-mark');
})->with($fields);

test('it should hide the mark of the config in a single field', function () {
    config()->set('wireui.style.required-mark', '*');

    expect($this->requiredMark(render('<x-input name="field" label="Label" required :required-mark="false" />')))->toBeNull();
});

test('it should show the mark beside the left label of a switch', function () {
    config()->set('wireui.style.required-mark', '*');

    $html = render('<x-toggle name="field" left-label="Left" required />');

    expect($this->requiredMark($html))->toBe('*')
        ->and(substr_count(render('<x-toggle name="field" left-label="Left" label="Right" required />'), 'form.wrapper.required'))->toBe(1);
});

test('it should show the mark beside a label slot', function () {
    config()->set('wireui.style.required-mark', '*');

    expect($this->requiredMark(render('<x-input name="field" required><x-slot:label>Label</x-slot:label></x-input>')))->toBe('*');
});

test('it should show the mark as text', function () {
    $html = render('<x-input name="field" label="Label" required :required-mark="$mark" />', ['mark' => '<img src=x>']);

    expect($this->requiredMark($html))->toBe('&lt;img src=x&gt;');
});

test('it should use the mark of the config when the attribute has no value', function () {
    expect($this->requiredMark(render('<x-input name="field" label="Label" required required-mark />')))->toBeNull();

    config()->set('wireui.style.required-mark', '*');

    expect($this->requiredMark(render('<x-input name="field" label="Label" required required-mark />')))->toBe('*');
});
