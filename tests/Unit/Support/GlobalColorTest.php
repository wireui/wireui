<?php

use WireUi\Components\Alert\WireUi\Color\Solid;
use WireUi\Enum\Packs\Color;

$colors = [
    Color::PRIMARY, Color::SECONDARY, Color::POSITIVE, Color::NEGATIVE, Color::WARNING, Color::INFO,
    Color::SLATE, Color::GRAY, Color::ZINC, Color::NEUTRAL, Color::STONE, Color::RED, Color::ORANGE,
    Color::YELLOW, Color::AMBER, Color::LIME, Color::GREEN, Color::EMERALD, Color::TEAL, Color::CYAN,
    Color::SKY, Color::BLUE, Color::INDIGO, Color::VIOLET, Color::PURPLE, Color::FUCHSIA, Color::PINK, Color::ROSE,
];

test('it should apply the global color to every component', function (string $color) {
    config()->set('wireui.style.color', $color);

    expect(render('<x-input name="field" />'))->toContain("focus-within:ring-{$color}-600")
        ->and(render('<x-checkbox name="field" />'))->toContain("text-{$color}-600")
        ->and(render('<x-radio name="field" />'))->toContain("text-{$color}-600")
        ->and(render('<x-toggle name="field" />'))->toContain("peer-checked:bg-{$color}-600")
        ->and(render('<x-alert title="Alert" flat />'))->toContain("bg-{$color}-50")
        ->and(render('<x-alert title="Alert" solid />'))->toContain("bg-{$color}-600")
        ->and(render('<x-alert title="Alert" outline />'))->toContain("border-{$color}-600")
        ->and(render('<x-button label="Button" />'))->toContain("{$color}-")
        ->and(render('<x-badge label="Badge" />'))->toContain("{$color}-");
})->with($colors);

test('it should keep the icons of the solid alerts', function (string $color, string $icon) {
    expect((new Solid)->all()[$color]['icon'])->toBe($icon);
})->with([
    [Color::RED, 'x-circle'],
    [Color::EMERALD, 'check-circle'],
    [Color::BLUE, 'x-circle'],
]);

test('it should define each color once in every pack', function (string $file) {
    preg_match_all('/Color::[A-Z]+(?= =>)/', file_get_contents($file), $colors);

    expect($colors[0])->toBe(array_values(array_unique($colors[0])));
})->with(fn () => glob(__DIR__.'/../../../src/Components/*/WireUi/{,*/}{Color,Solid,Flat,Outline,Light}.php', GLOB_BRACE));
