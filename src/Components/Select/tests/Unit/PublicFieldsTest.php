<?php

namespace WireUi\Components\Select\tests\Unit;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;

dataset('private options', [
    'model' => [fn () => (new class extends Model
    {
        protected $guarded = [];

        protected $hidden = ['password'];
    })->newInstance(['id' => 1, 'name' => 'Ana', 'email' => 'private-email', 'password' => 'private-hash'])],
    'object' => [fn () => new class
    {
        public int $id = 1;

        public string $name = 'Ana';

        protected string $email = 'private-email';

        private string $password = 'private-hash';
    }],
]);

function sentToThePage(string $html): string
{
    return preg_replace_callback(
        "/atob\('([^']*)'\)/",
        fn (array $match): string => base64_decode($match[1]),
        html_entity_decode($html, ENT_QUOTES),
    );
}

test('it should only send the public fields of an option', function (object $option) {
    $html = Blade::render(
        '<x-select name="user" :options="[$option]" option-label="name" option-value="id" />',
        ['option' => $option],
    );

    expect(sentToThePage($html))->toContain('"label":"Ana"', '"value":1')->not->toContain('private-');
})->with('private options');

test('it should only send the public fields to the option slots', function (string $component, object $option) {
    $html = Blade::render("<x-{$component} :option=\"\$option\" label=\"Ana\" value=\"1\" />", ['option' => $option]);

    expect(sentToThePage($html))->toContain('"label":"Ana"')->not->toContain('private-');
})->with(['select.option', 'select.user-option'])->with('private options');

test('it should keep the other fields of an array or an object', function (mixed $option) {
    $html = Blade::render(
        '<x-select name="user" :options="[$option]" option-label="name" option-value="id" />',
        ['option' => $option],
    );

    expect(sentToThePage($html))->toContain('"label":"Ana"', '"src":"ana.png"');
})->with([
    'array' => [['id' => 1, 'name' => 'Ana', 'src' => 'ana.png']],
    'object' => [(object) ['id' => 1, 'name' => 'Ana', 'src' => 'ana.png']],
]);
