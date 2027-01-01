<?php

use Illuminate\Support\Arr;

test('it should have every english key in persian', function () {
    $keys = fn (string $locale): array => array_keys(Arr::dot(require __DIR__."/../../src/lang/{$locale}/messages.php"));

    expect(array_diff($keys('en'), $keys('fa')))->toBe([]);
});

test('it should show the number of errors in every language', function (string $locale) {
    app()->setLocale($locale);

    foreach ([2, 3, 5, 11, 21, 101] as $count) {
        expect(trans_choice('wireui::messages.errors.title', $count))->toContain('{errors}');
    }
})->with(fn (): array => array_map('basename', glob(dirname(__DIR__, 2).'/src/lang/*')));
