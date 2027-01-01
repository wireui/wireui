<?php

namespace Tests\Unit\Components;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\UnitTestCase;

class SelectPublicFieldsTest extends UnitTestCase
{
    public static function privateOptions(): array
    {
        $model = new class() extends Model
        {
            protected $guarded = [];

            protected $hidden = ['password'];
        };

        $object = new class()
        {
            public int $id = 1;

            public string $name = 'Ana';

            protected string $email = 'private-email';

            private string $password = 'private-hash';
        };

        return [
            'model' => [fn () => $model->newInstance([
                'id'       => 1,
                'name'     => 'Ana',
                'email'    => 'private-email',
                'password' => 'private-hash',
            ])],
            'object' => [fn () => $object],
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withViewErrors([]);
    }

    private function sentToThePage(string $html): string
    {
        return preg_replace_callback(
            "/atob\('([^']*)'\)/",
            fn (array $match): string => base64_decode($match[1]),
            html_entity_decode($html, ENT_QUOTES),
        );
    }

    #[DataProvider('privateOptions')]
    public function test_it_should_only_send_the_public_fields_of_an_option(callable $option): void
    {
        $html = $this->sentToThePage(Blade::render(
            '<x-select name="user" :options="[$option]" option-label="name" option-value="id" />',
            ['option' => $option()],
        ));

        $this->assertStringContainsString('"label":"Ana"', $html);
        $this->assertStringContainsString('"value":1', $html);
        $this->assertStringNotContainsString('private-', $html);
    }

    #[DataProvider('privateOptions')]
    public function test_it_should_only_send_the_public_fields_to_the_option_slots(callable $option): void
    {
        foreach (['select.option', 'select.user-option'] as $component) {
            $html = $this->sentToThePage(Blade::render(
                "<x-{$component} :option=\"\$option\" label=\"Ana\" value=\"1\" />",
                ['option' => $option()],
            ));

            $this->assertStringContainsString('"label":"Ana"', $html);
            $this->assertStringNotContainsString('private-', $html);
        }
    }

    public function test_it_should_keep_the_other_fields_of_an_array_or_an_object(): void
    {
        $user = ['id' => 1, 'name' => 'Ana', 'src' => 'ana.png'];

        foreach ([$user, (object) $user] as $option) {
            $html = $this->sentToThePage(Blade::render(
                '<x-select name="user" :options="[$option]" option-label="name" option-value="id" />',
                ['option' => $option],
            ));

            $this->assertStringContainsString('"src":"ana.png"', $html);
        }
    }
}
