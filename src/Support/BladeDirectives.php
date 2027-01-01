<?php

namespace WireUi\Support;

use Illuminate\Support\Str;
use Illuminate\View\ComponentAttributeBag;
use Livewire\Mechanisms\FrontendAssets\FrontendAssets;

class BladeDirectives
{
    public function confirmAction(string $expression): string
    {
        return "onclick=\"window.\$wireui.confirmAction({$expression}, '{{ \$__livewire->getId() }}')\"";
    }

    public function notify(string $expression): string
    {
        return "onclick=\"window.\$wireui.notify({$expression}, '{{ \$__livewire->getId() }}')\"";
    }

    public function styles(bool $absolute = true): string
    {
        $route = route('wireui.assets.styles', [], $absolute);

        $this->getManifestVersion('wireui.css', $route);

        return "<link href=\"{$route}\" rel=\"stylesheet\" type=\"text/css\">";
    }

    public function scripts(bool $absolute = true, array $attributes = []): string
    {
        $route = route('wireui.assets.scripts', [], $absolute);

        $this->getManifestVersion('wireui.js', $route);

        $attributes = new ComponentAttributeBag($attributes);

        return <<<HTML
        <script {$attributes->toHtml()}>{$this->hooksScript()}</script>
        <script src="{$route}" defer {$attributes->toHtml()}></script>
        HTML;
    }

    public function hooksScript(): string
    {
        $basePath = json_encode(Str::before(
            (string) parse_url(route('wireui.assets.scripts'), PHP_URL_PATH),
            '/wireui/assets/scripts',
        ));

        $scripts = <<<JS
            window.Wireui = {
                cache: {},
                basePath: {$basePath},
                hook(hook, callback) {
                    window.addEventListener(`wireui:\${hook}`, () => callback())
                },
                dispatchHook(hook) {
                    window.dispatchEvent(new Event(`wireui:\${hook}`))
                }
            }
        JS;

        return (fn () => (new $this)::minify($scripts))->call(new FrontendAssets);
    }

    public function getManifestVersion(string $file, ?string &$route = null): ?string
    {
        $path = dirname(__DIR__, 2)."/dist/{$file}";

        if (! file_exists($path)) {
            return null;
        }

        $version = hash_file('xxh128', $path);

        $route = $route ? "{$route}?id={$version}" : $route;

        return $version;
    }
}
