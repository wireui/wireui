<?php

namespace Tests\Unit\View;

use Illuminate\Support\Facades\File;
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

    $manifest = json_decode(file_get_contents(dirname(__DIR__, 3).'/dist/mix-manifest.json'), true);

    $version = str($manifest['/wireui.js'])->after('?id=');

    $wireuiScript = "<script src=\"/wireui/assets/scripts?id={$version}\" defer ></script>";

    $scripts = $bladeDirectives->scripts($absolute = false);

    expect($scripts)->toContain($hooksScript);

    expect($scripts)->toContain($wireuiScript);
});

test('it should render the styles link without a version when the manifest has no entry', function () {
    $bladeDirectives = new BladeDirectives;

    $expected = '<link href="/wireui/assets/styles" rel="stylesheet" type="text/css">';

    expect($bladeDirectives->getManifestVersion('wireui.css'))->toBeNull();

    expect($bladeDirectives->styles($absolute = false))->toBe($expected);
});

test('it should render all wireui scripts variation', function (string $text) {
    $html = render($text);

    expect($html)->toContain('<script src="');

    expect($html)->toContain('/wireui/assets/scripts');
})->with('wireui::scripts');
