<?php

namespace WireUi\Components\Tooltip\tests\Browser;

use Tests\Browser\BrowserTestCase;

class IndexTest extends BrowserTestCase
{
    public function test_it_should_show_the_tooltip_on_hover_and_on_focus(): void
    {
        $this->render(<<<'BLADE'
            <div style="padding: 100px">
                <x-tooltip text="Saves the form">
                    <x-button dusk="save" label="Save" />
                </x-tooltip>

                <x-button dusk="other" label="Other" />
            </div>
        BLADE)
            ->waitForAlpineJs()
            ->assertDontSee('Saves the form')
            ->mouseover('@save')
            ->waitForText('Saves the form')
            ->mouseover('@other')
            ->waitUntilMissingText('Saves the form')
            ->tap(fn ($browser) => $browser->script('document.querySelector(\'[dusk="save"]\').focus()'))
            ->waitForText('Saves the form')
            ->keys('@save', '{escape}')
            ->waitUntilMissingText('Saves the form');
    }
}
