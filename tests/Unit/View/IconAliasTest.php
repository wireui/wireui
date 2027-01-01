<?php

namespace Tests\Unit\View;

use Illuminate\Support\Facades\Blade;
use Illuminate\View\Component;
use Illuminate\View\DynamicComponent;
use WireUi\Facades\WireUi;
use WireUi\WireUiConfig;

class CustomIcon extends Component
{
    public function __construct(public string $name) {}

    public function render(): string
    {
        return '<svg data-icon="{{ $name }}"></svg>';
    }
}

$forgetResolvedComponents = function (): void {
    (function (): void {
        static::$compiler = null;
        static::$componentClasses = [];
    })->bindTo(null, DynamicComponent::class)();
};

beforeEach($forgetResolvedComponents);

afterEach($forgetResolvedComponents);

$useCustomLibrary = function (array $aliases): void {
    config()->set('wireui.icon', WireUiConfig::icon(['aliases' => $aliases]));
    config()->set('wireui.components.icon', ['class' => CustomIcon::class, 'alias' => 'custom-icon']);

    Blade::component(CustomIcon::class, 'custom-icon');
};

test('it should return the alias of an icon', function () {
    config()->set('wireui.icon', WireUiConfig::icon(['aliases' => ['x-mark' => 'x']]));

    expect(WireUi::icon('x-mark'))->toBe('x')
        ->and(WireUi::icon('user'))->toBe('user')
        ->and(config('wireui.icon.variant'))->toBe('outline');
});

test('it should use the aliases inside the components', function (string $component, string $icon) use ($useCustomLibrary) {
    $useCustomLibrary([$icon => "custom-{$icon}"]);

    expect($component)
        ->render()
        ->toContain("data-icon=\"custom-{$icon}\"")
        ->not->toContain("data-icon=\"{$icon}\"");
})->with([
    ['<x-input name="a" />', 'exclamation-circle'],
    ['<x-input name="a" icon="user" />', 'user'],
    ['<x-password name="a" />', 'eye'],
    ['<x-password name="a" />', 'eye-slash'],
    ['<x-select name="a" />', 'chevron-up-down'],
    ['<x-select name="a" />', 'x-mark'],
    ['<x-datetime-picker name="a" />', 'calendar'],
    ['<x-datetime-picker name="a" />', 'chevron-down'],
    ['<x-datetime-picker name="a" />', 'chevron-left'],
    ['<x-time-picker name="a" />', 'clock'],
    ['<x-color-picker name="a" />', 'swatch'],
    ['<x-number name="a" />', 'minus'],
    ['<x-modal-card name="a" title="b" />', 'x-mark'],
    ['<x-dialog />', 'x-mark'],
    ['<x-notifications />', 'x-mark'],
    ['<x-alert title="a" />', 'bell'],
    ['<x-avatar />', 'user'],
    ['<x-badge label="a" icon="user" right-icon="check" />', 'user'],
    ['<x-badge label="a" icon="user" right-icon="check" />', 'check'],
    ['<x-mini-badge icon="user" />', 'user'],
    ['<x-button icon="user" right-icon="check" />', 'user'],
    ['<x-button icon="user" right-icon="check" />', 'check'],
    ['<x-tags name="a" />', 'x-mark'],
    ['<x-file wire:model="a" />', 'arrow-up-tray'],
    ['<x-dropdown />', 'ellipsis-vertical'],
    ['<x-dropdown.item icon="user" label="a" />', 'user'],
]);

test('it should serve the icons of the script from the custom library', function () use ($useCustomLibrary) {
    $useCustomLibrary(['check-circle' => 'seal-check']);

    $this->get(route('wireui.icons', ['variant' => 'outline', 'icon' => 'check-circle']))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml; charset=utf-8')
        ->assertSee('data-icon="seal-check"', false);
});

test('it should serve the alias of a heroicon', function () {
    config()->set('wireui.icon', WireUiConfig::icon(['aliases' => ['check-circle' => 'hand-thumb-up']]));

    $response = $this->get(route('wireui.icons', ['variant' => 'outline', 'icon' => 'check-circle']))->assertOk();

    $path = str(render('<x-icon name="hand-thumb-up" />'))->betweenFirst(' d="', '"')->toString();

    expect($response->getContent())->toContain($path);
});

test('it should not accept other characters in the icon name', function () {
    $this->get('/wireui/icons/outline/..%2Fuser')->assertNotFound();
    $this->get('/wireui/icons/outline/components.outline.user')->assertNotFound();
});

test('it should not hide any icon name from the aliases', function (string $view) {
    preg_match_all('/<x-dynamic-component\b(?:[^>"]|"[^"]*")*>/', file_get_contents($view), $components);

    $names = collect($components[0])
        ->filter(fn (string $component): bool => str_contains($component, "WireUi::component('icon')"))
        ->reject(fn (string $component): bool => str_contains($component, '$spinnerRemove'));

    expect($names->reject(fn (string $component): bool => str_contains($component, ':name="WireUi::icon('))->all())->toBe([]);
})->with(fn () => glob(__DIR__.'/../../../src/Components/*/views/{,*/}*.blade.php', GLOB_BRACE));
