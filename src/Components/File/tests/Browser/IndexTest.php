<?php

namespace WireUi\Components\File\tests\Browser;

use Livewire\Component;
use Livewire\Livewire;
use Livewire\WithFileUploads;
use Tests\Browser\BrowserTestCase;

class IndexTest extends BrowserTestCase
{
    public function test_it_should_upload_and_remove_a_file(): void
    {
        Livewire::visit(new class extends Component
        {
            use WithFileUploads;

            public $documents = [];

            public function render(): string
            {
                return <<<'BLADE'
                <div>
                    <b dusk="count">{{ count($documents) }} files</b>

                    <x-file dusk="documents" wire:model="documents" label="Documents" multiple />
                </div>
                BLADE;
            }
        })
            ->waitForAlpineJs()
            ->attach('@documents', __FILE__)
            ->waitForText('IndexTest.php')
            ->waitForTextIn('@count', '1 files')
            ->click('button[aria-label="Remove IndexTest.php"]')
            ->waitForTextIn('@count', '0 files')
            ->assertDontSee('IndexTest.php');
    }
}
