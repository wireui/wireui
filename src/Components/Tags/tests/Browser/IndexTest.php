<?php

namespace WireUi\Components\Tags\tests\Browser;

use Livewire\Component;
use Livewire\Livewire;
use Tests\Browser\BrowserTestCase;

class IndexTest extends BrowserTestCase
{
    public function test_it_should_add_and_remove_tags(): void
    {
        Livewire::visit(new class extends Component
        {
            public array $emails = ['first'];

            public function render(): string
            {
                return <<<'BLADE'
                <div>
                    <b dusk="model">{{ implode('|', $emails) }}</b>

                    <x-tags dusk="tags" wire:model.live="emails" label="Emails" :max="3" />
                </div>
                BLADE;
            }
        })
            ->waitForAlpineJs()
            ->type('@tags', 'second,')
            ->waitForTextIn('@model', 'first|second')
            ->assertInputValue('@tags', '')
            ->keys('@tags', 'third', '{enter}')
            ->waitForTextIn('@model', 'first|second|third')
            ->assertAttribute('@tags', 'readonly', 'readonly')
            ->keys('@tags', '{backspace}')
            ->waitUntilMissingText('first|second|third')
            ->assertSeeIn('@model', 'first|second')
            ->click('[form-wrapper="emails"] button[aria-label="Remove first"]')
            ->waitUntilMissingText('first|second')
            ->assertSeeIn('@model', 'second');
    }
}
