<?php

namespace WireUi\Components\Tags\tests\Unit;

use WireUi\Components\Tags\Index as Tags;
use WireUi\Components\Wrapper\WireUi\Color;

beforeEach(function () {
    $this->component = (new Tags)->withName('tags');
});

test('it should have array properties', function () {
    expect($this->invokeProperty($this->component, 'props'))->toBe(['max' => null]);
});

test('it should pass the options to the script', function () {
    expect('<x-tags name="emails" :max="5" />')->render()->toContain('x-data="wireui_tags"')->toContain('{max:5,locked:false,');

    expect('<x-tags name="emails" />')->render()->toContain('{max:null,locked:false,');
});

test('it should not validate the text input as the field', function () {
    $html = render('<x-tags name="emails" label="Emails" placeholder="Add" required max="3" />');

    preg_match('/<input(?![^>]*type="hidden")[^>]*>/s', $html, $input);

    expect($input[0])
        ->toContain('id="emails"')
        ->not->toContain('name=')
        ->not->toContain('required')
        ->not->toContain('max=');
});

test('it should start with the tags of the value', function (string $value) {
    expect("<x-tags name=\"emails\" {$value} />")
        ->render()
        ->toContain('value="[&quot;a&quot;,&quot;b&quot;]"');
})->with([
    'array' => [':value="[\'a\', \'b\']"'],
    'json' => [':value="json_encode([\'a\', \'b\'])"'],
]);

test('it should set random color in component', function () {
    $pack = $this->getRandomPack(Color::class);

    $color = data_get($pack, 'key');

    expect('<x-tags :$color />')->render(compact('color'))->toContain(data_get($pack, 'class.input'));
});

test('it should lock the field in the script', function (string $attribute) {
    expect("<x-tags name=\"emails\" {$attribute} />")->render()->toContain('locked:true,');
})->with(['readonly', 'disabled']);
