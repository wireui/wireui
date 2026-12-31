<?php

namespace Tests\Unit\Traits\Components;

use Illuminate\Support\Facades\Blade;

beforeEach(fn () => request()->setLaravelSession(session()->driver()));

test('it should escape the old input in the value attribute', function (string $component) {
    session()->flashInput(['user' => '"><img src=x onerror=alert(1)>']);

    $html = Blade::render("<x-{$component} name=\"user\" />");

    expect($html)
        ->not->toContain('<img')
        ->toContain('value="&quot;&gt;&lt;img src=x onerror=alert(1)&gt;"');
})->with(['input', 'password', 'number', 'color-picker', 'checkbox', 'radio', 'toggle', 'textarea', 'native-select']);

test('it should escape the value once', function () {
    $html = Blade::render('<x-input name="user" :value="$value" />', ['value' => "Tom & Jerry's"]);

    expect($html)->toContain('value="Tom &amp; Jerry&#039;s"');
});

test('it should escape the value of the hidden input once', function (array $oldInput) {
    session()->flashInput($oldInput);

    $html = Blade::render('<x-select name="user" :value="$value" :options="[]" />', ['value' => "Tom & Jerry's"]);

    expect($html)
        ->toContain('value="Tom &amp; Jerry&#039;s"')
        ->not->toContain('&amp;amp;');
})->with([
    'given value' => [[]],
    'old input' => [['user' => "Tom & Jerry's"]],
]);
