<?php

test('it should only use classes that follow the text direction', function (string $file) {
    $physicalClass = '/(?<![\w-])(?:[a-z]+:)*!?-?(?:pl|pr|ml|mr|rounded-(?:l|r|tl|tr|bl|br)|border-(?:l|r)|text-(?:left|right))(?:-[\w.\/]+)?!?(?![\w-])/';

    preg_match_all($physicalClass, preg_replace('/<!--.*?-->/s', '', file_get_contents($file)), $classes);

    expect($classes[0])->toBe([]);
})->with(fn () => [
    ...glob(__DIR__.'/../../../src/Components/*/views/{,*/}*.blade.php', GLOB_BRACE),
    ...glob(__DIR__.'/../../../src/Components/*/WireUi/{,*/}*.php', GLOB_BRACE),
]);

test('it should move the toggle to the other side in rtl', function (string $size, string $translate) {
    expect("<x-toggle name=\"field\" {$size} />")
        ->render()
        ->toContain("checked:translate-x-{$translate} rtl:checked:-translate-x-{$translate}");
})->with([
    ['xs', '3'],
    ['sm', '3'],
    ['md', '3.5'],
    ['lg', '4'],
    ['xl', '5.5'],
]);

test('it should flip the arrows of the calendar in rtl', function (string $action) {
    preg_match_all('/<button[^>]*x-on:click="'.$action.'"[^>]*>/s', render('<x-datetime-picker name="field" />'), $buttons);

    expect($buttons[0])->toHaveCount(1)
        ->and($buttons[0][0])->toContain('rtl:rotate-180');
})->with(['previous', 'next']);
