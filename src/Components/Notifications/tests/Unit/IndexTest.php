<?php

namespace WireUi\Components\Notifications\tests\Unit;

use WireUi\Components\Notifications\Index as Notifications;
use WireUi\Components\Notifications\WireUi\Position;

beforeEach(function () {
    $this->component = (new Notifications)->withName('notifications');
});

test('it should have array properties', function () {
    $packs = $this->invokeProperty($this->component, 'packs');

    expect($packs)->toBe(['position']);

    $props = $this->invokeProperty($this->component, 'props');

    expect($props)->toBe([
        'timeout' => 8500,
        'z-index' => null,
        'mobile-position' => 'bottom',
    ]);
});

test('it should have properties in component', function () {
    $this->runWireUiComponent($this->component);

    expect($this->component)->toHaveProperties([
        // Props
        'zIndex',
        // Packs
        'position',
        'positionClasses',
    ]);
});

test('it should set random position in component', function () {
    $pack = $this->getRandomPack(Position::class);

    $this->setAttributes($this->component, [
        'position' => $position = data_get($pack, 'key'),
    ]);

    $this->runWireUiComponent($this->component);

    $class = data_get($pack, 'class');

    expect($this->component->position)->toBe($position);
    expect($this->component->positionClasses)->toBe($class);

    expect('<x-notifications :$position />')->render(compact('position'))->toContain($class);
});

test('it should set random z-index in component', function () {
    $this->setAttributes($this->component, [
        'z-index' => $zIndex = fake()->randomElement(['z-10', 'z-20', 'z-30', 'z-40', 'z-50']),
    ]);

    $this->runWireUiComponent($this->component);

    expect($this->component->zIndex)->toBe($zIndex);

    expect('<x-notifications :$zIndex />')->render(compact('zIndex'))->toContain($zIndex);
});

test('it should set the default timeout', function (string $attribute, string $expected) {
    expect("<x-notifications {$attribute} />")->render()->toContain("timeout:{$expected},");
})->with([
    'default' => ['', '8500'],
    'custom' => [':timeout="4000"', '4000'],
    'disabled' => [':timeout="false"', 'false'],
]);

test('it should set the position on small screens', function (string $attribute, string $expected) {
    expect("<x-notifications {$attribute} />")->render()->toContain("fixed inset-0 flex {$expected} ");
})->with([
    'default' => ['', 'items-end'],
    'bottom' => ['mobile-position="bottom"', 'items-end'],
    'top' => ['mobile-position="top"', 'items-start'],
]);

test('it should pass the notifications of the session to the script', function () {
    $notification = ['options' => ['title' => '<b>Saved</b>'], 'componentId' => 'id'];
    $confirmation = ['options' => ['title' => 'Sure?'], 'componentId' => 'id'];

    session()->flash('wireui:notification', $notification);
    session()->flash('wireui:confirm-notification', $confirmation);

    expect(html_entity_decode(render('<x-notifications />')))
        ->toContain("notification:JSON.parse(atob('".base64_encode(json_encode($notification))."'))")
        ->toContain("confirmation:JSON.parse(atob('".base64_encode(json_encode($confirmation))."'))");
});

test('it should not pass a notification when the session is empty', function () {
    expect('<x-notifications />')->render()->toContain('notification:null,confirmation:null,');
});
