<?php

namespace Tests\Browser\Select;

use Laravel\Dusk\Browser;
use Tests\Browser\BrowserTestCase;

class Test extends BrowserTestCase
{
    public function test_it_should_show_validation_message()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, Component::class)
                ->click('@validate')
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSee('Select any value'));
        });
    }
    public function test_it_should_render_option_labels_and_descriptions_as_text()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, OptionEscapingComponent::class)
                ->waitUsing(7, 100, fn () => $browser->assertSee('<img src=x onerror="window.injected = true">'))
                ->openSelect('model')
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('[name="wireui.select.options.model"] > ul', 'Safe Option'))
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('[name="wireui.select.options.model"] > ul', '<img src=y onerror="window.injected = true">'))
                ->pause(500)
                ->assertScript('window.injected === undefined');
        });
    }
    public function test_it_should_select_one_option_from_simples_options_list()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, Component::class)
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    document.querySelector('input[name="model"]').click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('[name="wireui.select.options.model"] > ul', 'Array Option 2'))
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    document.querySelectorAll('[name="wireui.select.options.model"] [select-option]')[1].click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@model', 'Array Option 2'))
                ->tap(fn (Browser $browser) => $browser->openSelect('model'))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('[name="wireui.select.options.model"] > ul', 'Array Option 1'))
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    document.querySelectorAll('[name="wireui.select.options.model"] [select-option]')[0].click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@model', 'Array Option 1'));
        });
    }
    public function test_it_should_select_one_option_from_labeled_options_list()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, Component::class)
                ->tap(fn (Browser $browser) => $browser->openSelect('model2'))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('[name="wireui.select.options.model2"]', 'Label Option 2'))
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    document.querySelectorAll('[name="wireui.select.options.model2"] [select-option]')[1].click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@model2', '2'))
                ->waitUsing(7, 100, fn () => $browser->assertInputValue('model2', '2'))
                ->pause(500)
                ->tap(fn (Browser $browser) => $browser->openSelect('model2'))
                ->pause(500)
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    document.querySelectorAll('[name="wireui.select.options.model2"] [select-option]')[0].click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@model2', '1'));
        });
    }
    public function test_it_should_select_and_unselect_multiples_options()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, Component::class)
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    document.querySelector('input[name="model3"]').click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSee('A'))
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    const el = document.querySelector('div[name="wireui.select.options.model3"]');
                    el.querySelectorAll('[select-option]')[0].click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@model3', 'A'))
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    const el = document.querySelector('div[name="wireui.select.options.model3"]');
                    el.querySelectorAll('[select-option]')[1].click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@model3', 'A,B'))
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    const el = document.querySelector('div[name="wireui.select.options.model3"]');
                    el.querySelectorAll('[select-option]')[0].click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@model3', 'B'));
        });
    }
    public function test_it_should_select_from_slot_list()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, Component::class)
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    document.querySelector('input[name="model4"]').click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSee('Option E'))
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    const el = document.querySelector('div[name="wireui.select.options.model4"]');

                    el.querySelectorAll('[select-option]')[1].click();
                JS))
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@model4', 'E'));
        });
    }
    public function test_it_should_cannot_select_readonly_and_disabled_options()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, Component::class)
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    document.querySelector('input[name="model5"]').click();
                JS))
                ->pause(500)
                ->waitForText('Normal Option 3')
                ->assertSee('Normal Option 3')
                ->tap(fn (Browser $browser) => $browser->script(<<<JS
                    const el = document.querySelector('div[name="wireui.select.options.model5"]');

                    el.querySelectorAll('[select-option]')[2].click();
                    el.querySelectorAll('[select-option]')[1].click();
                    el.querySelectorAll('[select-option]')[0].click();
                JS))
                ->pause(500)
                ->waitForTextIn('@model5', 'normal')
                ->assertSeeIn('@model5', 'normal');
        });
    }
    public function test_it_should_load_and_search_options_from_the_api()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, Component::class)
                ->openSelect('asyncModel')
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSee('Pedro'))
                ->wireuiSelectValue('asyncModel', 0)
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@asyncModel', 1))
                ->openSelect('asyncModel')
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSee('Pedro'))
                ->typeSlowly('div[wire\\:key="asyncModel"] input[x-ref="search"]', 'kei')
                ->pause(1000)
                ->pause(500)
                ->assertSee('Keithy')
                ->wireuiSelectValue('asyncModel', 0)
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSeeIn('@asyncModel', 2));
        });
    }
    public function test_it_should_load_from_the_api_with_nested_data()
    {
        $this->browse(function (Browser $browser) {
            $this->visit($browser, Component::class)
                ->openSelect('asyncModelNestedData')
                ->pause(500)
                ->waitUsing(7, 100, fn () => $browser->assertSee('Tommy'));
        });
    }
}
