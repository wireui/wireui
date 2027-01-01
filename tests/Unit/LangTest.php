<?php

use Illuminate\Support\Arr;

test('it should have every english key in persian', function () {
    $keys = fn (string $locale): array => array_keys(Arr::dot(require __DIR__."/../../src/lang/{$locale}/messages.php"));

    expect(array_diff($keys('en'), $keys('fa')))->toBe([]);
});
