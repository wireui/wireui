<?php

namespace Tests\Unit\Support\BladeDirectives;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

test('it should render the value as a script expression', function (string $value, string $expected) {
    $this->blade("@toJs({$value})")->assertSee($expected, escape: false);
})->with([
    ['null', 'null'],
    ['true', 'true'],
    ['1', '1'],
    ['"foo"', '\'foo\''],
    ['["foo"]', 'JSON.parse(atob(\'WyJmb28iXQ==\'))'],
]);

test('it should keep hostile strings inside the script string', function (string $directive, string $value) {
    $html = (string) $this->blade($directive, ['value' => $value]);

    expect(trim($html))->toMatch('/^\'(?:[^\'"<>&\\\\]|\\\\u[0-9a-f]{4}|\\\\[\\\\\/])*\'$/i');
})->with([
    'toJs' => ['@toJs($value)'],
    'entangleable' => ['@entangleable(\'name\', $value)'],
])->with([
    'quote' => ["'+alert(1)+'"],
    'backslash' => ["\\'+alert(1)}//"],
    'markup' => ['"><img src=x onerror=alert(1)>'],
]);

test('it should keep hostile component attributes inside the script string', function (string $component) {
    View::share('errors', new ViewErrorBag());

    $html = (string) $this->blade($component, ['value' => "'+alert(1)+'\"><img src=x>"]);

    expect($html)
        ->toContain("'\\u0027+alert(1)+\\u0027\\u0022\\u003E\\u003Cimg src=x\\u003E'")
        ->not->toContain('<img src=x>')
        ->not->toContain('&#039;+alert(1)');
})->with([
    'select placeholder' => ['<x-select name="user" :placeholder="$value" />'],
    'currency thousands' => ['<x-inputs.currency name="price" :thousands="$value" />'],
    'currency decimal' => ['<x-inputs.currency name="price" :decimal="$value" />'],
    'datetime format' => ['<x-datetime-picker name="date" :display-format="$value" />'],
]);

test('it should keep a hostile mask inside the script string', function () {
    View::share('errors', new ViewErrorBag());

    $html = (string) $this->blade('<x-inputs.maskable name="code" :mask="$value" />', ['value' => "'+alert(1)+'"]);

    expect(html_entity_decode($html, ENT_QUOTES))->toContain("mask: '\\u0027+alert(1)+\\u0027'");
});
