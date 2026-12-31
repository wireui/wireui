<?php

namespace Tests\Unit\Support;

use Illuminate\Support\HtmlString;
use WireUi\Facades\WireUi;

test('it should keep hostile strings inside the script string', function (string $value) {
    $expression = WireUi::toJs(['placeholder' => $value]);

    expect($expression)->toMatch('/^\{placeholder:\'(?:[^\'"<>&\\\\]|\\\\u[0-9a-f]{4}|\\\\[\\\\\/])*\',\}$/i');
})->with([
    'quote' => ["'+alert(1)+'"],
    'backslash' => ["\\'+alert(1)}//"],
    'markup' => ['"><img src=x onerror=alert(1)>'],
]);

test('it should convert blade escaped strings back to the original text', function () {
    $expression = WireUi::toJs(['placeholder' => e("Tom & Jerry's")]);

    expect($expression)->toBe("{placeholder:'Tom \\u0026 Jerry\\u0027s',}");
});

test('it should convert html strings to the original text', function () {
    $expression = WireUi::toJs(['label' => new HtmlString(e("Tom & Jerry's"))]);

    expect($expression)->toBe("{label:'Tom \\u0026 Jerry\\u0027s',}");
});
