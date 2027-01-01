<?php

use Illuminate\Support\Facades\File;

test('it should not depend on the class aliases of the application', function (string $view) {
    preg_match_all('/(?<![\\\\\w])(?!WireUi::)[A-Z]\w+::/', File::get($view), $aliases);

    expect($aliases[0])->toBe([]);
})->with(fn () => glob(__DIR__.'/../../../src/Components/*/views/{,*/}*.blade.php', GLOB_BRACE));
