<?php

namespace WireUi\Components\Tooltip\tests\Unit;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File as Files;
use Tests\Unit\TestCase;

class ExistingComponentTest extends TestCase
{
    private string $views;

    protected function defineEnvironment($app): void
    {
        $this->views = sys_get_temp_dir().'/wireui-tooltip-'.getmypid();

        Files::ensureDirectoryExists("{$this->views}/components");
        Files::put("{$this->views}/components/tooltip.blade.php", 'from the application');

        $app['config']->set('view.paths', [$this->views]);
    }

    protected function tearDown(): void
    {
        Files::deleteDirectory($this->views);

        parent::tearDown();
    }

    public function test_it_should_not_replace_the_component_of_the_application(): void
    {
        $this->assertSame('from the application', trim(Blade::render('<x-tooltip />')));
    }

    public function test_it_should_keep_the_other_components(): void
    {
        $this->assertStringContainsString('<button', Blade::render('<x-button />'));
    }
}
