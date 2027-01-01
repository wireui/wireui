<?php

namespace WireUi\Components\DatetimePicker\tests\Unit;

use Illuminate\Support\Carbon;
use WireUi\Components\DatetimePicker\Picker as DatetimePicker;
use WireUi\Components\Wrapper\WireUi\Color;
use WireUi\Components\Wrapper\WireUi\Rounded;
use WireUi\WireUi\Shadow;

beforeEach(function () {
    $this->component = (new DatetimePicker)->withName('datetime-picker');
});

test('it should have array properties', function () {
    $packs = $this->invokeProperty($this->component, 'packs');

    expect($packs)->toBe([]);

    $props = $this->invokeProperty($this->component, 'props');

    expect($props)->toBe([
        'max' => null,
        'min' => null,
        'label' => null,
        'range' => false,
        'interval' => 1,
        'max-time' => 24,
        'min-time' => 0,
        'multiple' => false,
        'timezone' => null,
        'clearable' => true,
        'right-icon' => 'calendar',
        'time-format' => 12,
        'multiple-max' => 0,
        'parse-format' => null,
        'without-time' => false,
        'without-tips' => false,
        'allowed-dates' => [],
        'start-of-week' => Carbon::SUNDAY,
        'user-timezone' => null,
        'disabled-dates' => [],
        'disabled-years' => [],
        'display-format' => null,
        'disabled-months' => [],
        'without-timezone' => false,
        'disabled-weekdays' => [],
        'disable-past-dates' => false,
        'without-time-seconds' => false,
        'requires-confirmation' => false,
    ]);
});

test('it should have properties in component', function () {
    $this->runWireUiComponent($this->component);

    expect($this->component)->toHaveProperties([
        // Props
        'max',
        'min',
        'maxTime',
        'minTime',
        'interval',
        'multiple',
        'timezone',
        'clearable',
        'rightIcon',
        'timeFormat',
        'multipleMax',
        'parseFormat',
        'startOfWeek',
        'withoutTime',
        'withoutTips',
        'allowedDates',
        'userTimezone',
        'displayFormat',
        'disabledDates',
        'disabledYears',
        'disabledMonths',
        'withoutTimezone',
        'disabledWeekdays',
        'disablePastDates',
        'withoutTimeSeconds',
        'requiresConfirmation',
        // Packs
        'color',
        'rounded',
        'squared',
        'colorClasses',
        'roundedClasses',
    ]);

    expect($this->component->rightIcon)->toBe('calendar');
});

test('it should set random color in component', function () {
    $pack = $this->getRandomPack(Color::class);

    $this->setAttributes($this->component, [
        'color' => $color = data_get($pack, 'key'),
    ]);

    $this->runWireUiComponent($this->component);

    $class = data_get($pack, 'class');

    expect($this->component->color)->toBe($color);
    expect($this->component->colorClasses)->toBe($class);

    expect('<x-datetime-picker :$color />')
        ->render(compact('color'))
        ->toContain(data_get($class, 'input'));
});

test('it should set random shadow in component', function () {
    $pack = $this->getRandomPack(Shadow::class);

    $this->setAttributes($this->component, [
        'shadow' => $shadow = data_get($pack, 'key'),
    ]);

    $this->runWireUiComponent($this->component);

    expect('<x-datetime-picker :$shadow />')
        ->render(compact('shadow'))
        ->toContain(data_get($pack, 'class'));
});

test('it should set random rounded in component', function () {
    $pack = $this->getRandomPack(Rounded::class);

    $this->setAttributes($this->component, [
        'rounded' => $rounded = data_get($pack, 'key'),
    ]);

    $this->runWireUiComponent($this->component);

    $class = data_get($pack, 'class');

    expect($this->component->squared)->toBeFalse();
    expect($this->component->rounded)->toBe($rounded);
    expect($this->component->roundedClasses)->toBe($class);

    expect('<x-datetime-picker :$rounded />')
        ->render(compact('rounded'))
        ->toContain(data_get($class, 'input'));
});

test('it should pass the interval to the time selector', function (string $attribute, string $expected) {
    expect("<x-datetime-picker {$attribute} />")
        ->render()
        ->toContain("x-props=\"{interval:{$expected},militaryTime");
})->with([
    'default' => ['', '1'],
    'custom' => ['interval="15"', '15'],
]);

test('it should pick a range of dates without time', function () {
    $html = html_entity_decode(render('<x-datetime-picker range multiple />'));

    preg_match("/calendar:JSON\.parse\(atob\('([^']+)'\)\)/", $html, $calendar);
    preg_match("/timePicker:JSON\.parse\(atob\('([^']+)'\)\)/", $html, $timePicker);

    expect(json_decode(base64_decode($calendar[1]), true))
        ->toMatchArray(['range' => true])
        ->and(data_get(json_decode(base64_decode($calendar[1]), true), 'multiple.enabled'))->toBeFalse()
        ->and(data_get(json_decode(base64_decode($timePicker[1]), true), 'enabled'))->toBeFalse();
});

test('it should start with the range of the value', function () {
    expect('<x-datetime-picker range name="period" :value="[\'start\' => \'2025-09-05\', \'end\' => \'2025-09-10\']" />')
        ->render()
        ->toContain('value="{&quot;start&quot;:&quot;2025-09-05&quot;,&quot;end&quot;:&quot;2025-09-10&quot;}"');
});
