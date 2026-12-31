<?php

use Illuminate\Support\Str;

$texts = [
    'input label' => '<x-input name="field" %s />|label',
    'input corner' => '<x-input name="field" %s />|corner',
    'input description' => '<x-input name="field" %s />|description',
    'input prefix' => '<x-input name="field" %s />|prefix',
    'input suffix' => '<x-input name="field" %s />|suffix',
    'select label' => '<x-select name="field" %s />|label',
    'native select placeholder' => '<x-native-select name="field" :options="[1]" %s />|placeholder',
    'select empty message' => '<x-select name="field" %s />|empty-message',
    'toggle label' => '<x-toggle name="field" %s />|label',
    'toggle left label' => '<x-toggle name="field" %s />|left-label',
    'toggle description' => '<x-toggle name="field" %s />|description',
    'label' => '<x-label %s />|text',
    'description' => '<x-description %s />|text',
    'button' => '<x-button %s />|label',
    'mini button' => '<x-mini-button %s />|label',
    'badge' => '<x-badge %s />|label',
    'mini badge' => '<x-mini-badge %s />|label',
    'link' => '<x-link %s />|label',
    'avatar' => '<x-avatar %s />|label',
    'avatar alt' => '<x-avatar src="/a.png" %s />|alt',
    'dropdown item' => '<x-dropdown.item %s />|label',
    'dropdown header' => '<x-dropdown.header %s />|label',
    'card title' => '<x-card %s />|title',
    'modal card title' => '<x-modal-card name="modal" %s />|title',
    'alert title' => '<x-alert %s />|title',
    'dialog title' => '<x-dialog %s />|title',
    'dialog description' => '<x-dialog %s />|description',
];

$cases = collect($texts)->flatMap(function (string $text, string $name): array {
    [$component, $attribute] = explode('|', $text);

    return [
        "{$name} bound" => [sprintf($component, ":{$attribute}=\"\$text\"")],
        "{$name} echoed" => [sprintf($component, "{$attribute}=\"{{ \$text }}\"")],
    ];
})->all();

test('it should show the text as it was written', function (string $component) {
    $html = render($component, ['text' => "Aujourd'hui & demain"]);

    expect($html)
        ->toContain('Aujourd&#039;hui &amp; demain')
        ->not->toContain('&amp;#039;')
        ->not->toContain('&amp;amp;');
})->with($cases);

test('it should never render the text as markup', function (string $component) {
    $html = render($component, ['text' => '<img src=x onerror="alert(1)">']);

    expect($html)
        ->toContain('&lt;img src=x onerror=&quot;alert(1)&quot;&gt;')
        ->not->toContain('<img src=x');
})->with($cases);

test('it should escape the markup of a static text', function () {
    expect('<x-badge label="<b>bold</b>" />')
        ->render()
        ->toContain('&lt;b&gt;bold&lt;/b&gt;');
});

test('it should keep the markup of a slot', function () {
    expect('<x-input name="field"><x-slot:label><b>bold</b></x-slot:label></x-input>')
        ->render()
        ->toContain('<b>bold</b>');
});

test('it should keep the text of a user option in the list and in the script data', function (string $attributes) {
    $html = render("<x-select.user-option value=\"1\" {$attributes} />", ['text' => "Aujourd'hui & demain"]);

    expect(Str::between($html, '<span name="wireui.select.slot">', '</div>'))
        ->toContain('Aujourd&#039;hui &amp; demain')
        ->not->toContain('&amp;#039;');

    expect(Str::between($html, '<span name="wireui.select.option.data">', '</span>'))
        ->toContain('Aujourd\u0027hui \u0026 demain');
})->with([
    'label' => [':label="$text"'],
    'description' => ['label="a" :description="$text"'],
]);

test('it should never render a user option text as markup', function (string $attributes) {
    $html = render("<x-select.user-option value=\"1\" {$attributes} />", ['text' => '<img src=x onerror="alert(1)">']);

    expect($html)->not->toContain('<img src=x');
})->with([
    'label' => [':label="$text"'],
    'description' => ['label="a" :description="$text"'],
]);

test('it should show the title of the errors as it was written', function (string $attribute) {
    $this->withViewErrors(['name' => 'Required']);

    expect("<x-errors {$attribute} />")
        ->render(['text' => "Quelque chose n'est pas valide"])
        ->toContain('Quelque chose n&#039;est pas valide');
})->with([
    'bound' => [':title="$text"'],
    'echoed' => ['title="{{ $text }}"'],
]);

test('it should keep the query string of an image', function (string $component) {
    expect($component)
        ->render(['url' => 'https://example.com/a.png?expires=1&signature=2'])
        ->toContain('src="https://example.com/a.png?expires=1&amp;signature=2"');
})->with([
    'avatar' => ['<x-avatar :src="$url" />'],
    'user option' => ['<x-select.user-option value="1" label="a" :src="$url" />'],
    'user option from an array' => ['<x-select.user-option value="1" label="a" :option="[\'src\' => $url]" />'],
]);
