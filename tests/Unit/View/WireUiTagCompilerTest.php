<?php

namespace Tests\Unit\View;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use WireUi\Facades\WireUi;
use WireUi\Facades\WireUiDirectives;
use WireUi\Support\BladeDirectives;
use WireUi\View\WireUiTagCompiler;

test('it should match scripts and styles tags', function () {
    expect(render('<wireui:scripts />'))->toBe(WireUiDirectives::scripts());

    expect(render('<wireui:scripts/>'))->toBe(WireUiDirectives::scripts());

    expect(render('<wireui:styles />'))->toBe(WireUiDirectives::styles());

    expect(render('<wireui:styles/>'))->toBe(WireUiDirectives::styles());

    expect(render('foo<wireui:styles /><wireui:scripts />'))
        ->toBe('foo'.WireUiDirectives::styles().WireUiDirectives::scripts());
});

test('it should version the asset tags when the view renders instead of when it compiles', function () {
    $directory = sys_get_temp_dir().'/wireui-'.Str::random();

    File::ensureDirectoryExists($directory);

    File::put("{$directory}/assets.blade.php", '<wireui:styles /><wireui:scripts />@wireUiStyles');

    View::addLocation($directory);

    view('assets')->render();

    WireUi::partialMock()->shouldReceive('directives')->andReturn(new class extends BladeDirectives
    {
        public function getManifestVersion(string $file, ?string &$route = null): ?string
        {
            $route = "{$route}?id=next-release";

            return 'next-release';
        }
    });

    $html = view('assets')->render();

    File::deleteDirectory($directory);

    expect(substr_count($html, '/wireui/assets/styles?id=next-release'))->toBe(2);

    expect($html)->toContain('/wireui/assets/scripts?id=next-release');
});

test('it dont have matches', function () {
    $compiler = resolve(WireUiTagCompiler::class);

    $foo = $compiler->compile('<wireui:foo />');
    expect($foo)->toBe('<wireui:foo />');

    $bar = $compiler->compile('<wireui:bar />');
    expect($bar)->toBe('<wireui:bar />');
});

test('it should match rendered scripts link', function () {
    $bladeDirectives = new BladeDirectives;

    $hooksScript = $bladeDirectives->hooksScript();

    $version = $bladeDirectives->getManifestVersion('wireui.js');

    $scripts = $bladeDirectives->scripts($absolute = false);

    expect($version)->toBe(hash_file('xxh128', dirname(__DIR__, 3).'/dist/wireui.js'));

    expect($scripts)->toContain($hooksScript);

    expect($scripts)->toContain("<script src=\"/wireui/assets/scripts?id={$version}\" defer ></script>");
});

test('it should tell the script the base path of the application', function (string $url, string $basePath) {
    URL::forceRootUrl($url);

    expect((new BladeDirectives)->hooksScript())->toContain("basePath: \"{$basePath}\"");
})->with([
    'domain' => ['https://example.com', ''],
    'subfolder' => ['https://example.com/shop', '\\/shop'],
    'nested subfolder' => ['https://example.com/shop/public', '\\/shop\\/public'],
]);

test('it should not version a missing asset', function () {
    $route = '/wireui/assets/missing';

    $version = (new BladeDirectives)->getManifestVersion('missing.js', $route);

    expect($version)->toBeNull();

    expect($route)->toBe('/wireui/assets/missing');
});

test('it should match rendered styles link', function () {
    $bladeDirectives = new BladeDirectives;

    $expected = '<link href="/wireui/assets/styles" rel="stylesheet" type="text/css">';

    if ($version = $bladeDirectives->getManifestVersion('wireui.css')) {
        $expected = str_replace('assets/styles', "assets/styles?id={$version}", $expected);
    }

    expect($bladeDirectives->styles($absolute = false))->toBe($expected);
});

test('it should render all wireui scripts variation', function (string $text) {
    $html = render($text);

    expect($html)->toContain('<script src="');

    expect($html)->toContain('/wireui/assets/scripts');
})->with('wireui::scripts');

test('it should render relative asset urls', function () {
    expect(render('<wireui:scripts :absolute="false" />'))->toBe(WireUiDirectives::scripts(false));

    expect(render('<wireui:styles :absolute="false"/>'))->toBe(WireUiDirectives::styles(false));

    expect(render('<wireui:scripts :absolute="$absolute" />', ['absolute' => true]))->toBe(WireUiDirectives::scripts());
});
