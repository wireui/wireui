<?php

namespace WireUi\Components\File\tests\Unit;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\ViewException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Livewire\WithFileUploads;
use Mockery;
use WireUi\Components\File\Index as File;

beforeEach(function () {
    Storage::fake('tmp-for-tests');

    $this->uploadForm = fn (string $options = ''): Testable => Livewire::test(new class extends Component
    {
        use WithFileUploads;

        public $photos = [];

        public $avatar = null;

        public string $options = '';

        public function save(): void
        {
            $this->validate(['photos.*' => 'image', 'avatar' => 'nullable|image']);
        }

        public function render(): string
        {
            return "<div>
                <x-file wire:model=\"photos\" multiple accept=\"image/*\" label=\"Photos\" {$this->options} />
                <x-file wire:model=\"avatar\" label=\"Avatar\" />
            </div>";
        }
    }, ['options' => $options]);
});

test('it should need a livewire model', function () {
    render('<x-file name="photos" />');
})->throws(ViewException::class, 'The file component needs a wire:model.');

test('it should render a native file input', function () {
    $html = ($this->uploadForm)()->html();

    preg_match('/<input[^>]*type="file"[^>]*>/s', $html, $input);

    expect($input[0])
        ->toContain('wire:model="photos"')
        ->toContain('id="photos"')
        ->toContain('multiple="multiple"')
        ->toContain('accept="image/*"');
});

test('it should list the uploaded files', function () {
    ($this->uploadForm)()
        ->assertDontSee('size-of-')
        ->set('photos', [UploadedFile::fake()->image('beach.jpg')->size(1536), UploadedFile::fake()->create('notes.pdf', 10)])
        ->assertSee('beach.jpg')
        ->assertSee('1.5 MB')
        ->assertSee('notes.pdf')
        ->assertSee('10 KB')
        ->assertSeeHtml('alt="beach.jpg"')
        ->assertDontSeeHtml('alt="notes.pdf"');
});

test('it should list a single file', function () {
    ($this->uploadForm)()
        ->set('avatar', UploadedFile::fake()->image('me.png'))
        ->assertSee('me.png')
        ->assertSeeHtml('aria-label="Remove me.png"');
});

test('it should show the file name as text', function () {
    ($this->uploadForm)()
        ->set('avatar', UploadedFile::fake()->create('<img src=x>.pdf', 1))
        ->assertDontSeeHtml('<img src=x>');
});

test('it should disable the input of a blocked field', function (string $options, bool $isDisabled) {
    preg_match('/<input[^>]*wire:model="photos"[^>]*>/s', ($this->uploadForm)($options)->html(), $input);

    expect(str_contains($input[0], 'disabled="disabled"'))->toBe($isDisabled);
})->with([
    'enabled' => ['', false],
    'disabled' => ['disabled', true],
    'readonly' => ['readonly', true],
]);

test('it should ignore a file that no longer exists', function () {
    $file = fn (bool $exists): TemporaryUploadedFile => Mockery::mock(TemporaryUploadedFile::class, ['exists' => $exists]);

    $form = new class extends Component
    {
        public $photos = [];
    };

    $form->photos = [$file(false), $kept = $file(true)];

    $component = new File;
    $component->model = 'photos';

    expect($component->uploads($form)->all())->toBe([$kept]);
});

test('it should show the size of a file', function (int $bytes, string $size) {
    $file = Mockery::mock(TemporaryUploadedFile::class, ['getSize' => $bytes]);

    expect((new File)->fileSize($file))->toBe($size);
})->with([
    [0, '0 B'],
    [1023, '1023 B'],
    [1024, '1 KB'],
    [1536, '1.5 KB'],
    [5 * 1024 ** 2, '5 MB'],
    [3 * 1024 ** 4, '3072 GB'],
]);

test('it should show the text as it was written', function (string $attribute) {
    ($this->uploadForm)($attribute)->assertSeeHtml('Don&#039;t send originals')->assertDontSeeHtml('&amp;#039;');
})->with([
    'bound' => [':text="\'Don\\\'t send originals\'"'],
    'echoed' => ['text="{{ \'Don\\\'t send originals\' }}"'],
]);

test('it should not offer to remove files from a blocked field', function (string $attribute) {
    ($this->uploadForm)($attribute)
        ->set('photos', [UploadedFile::fake()->image('beach.jpg')])
        ->assertSee('beach.jpg')
        ->assertDontSeeHtml('aria-label="Remove beach.jpg"');
})->with(['disabled', 'readonly']);

test('it should show the validation error of one of the files', function () {
    ($this->uploadForm)()
        ->set('photos', [UploadedFile::fake()->create('notes.pdf', 1)])
        ->call('save')
        ->assertHasErrors('photos.0')
        ->assertSee('must be an image')
        ->assertSeeHtml('group-invalidated="true"');
});

test('it should have array properties', function () {
    $component = (new File)->withName('file');

    expect($this->invokeProperty($component, 'props'))->toBe(['text' => null]);
});

test('it should set the text of the drop area', function () {
    ($this->uploadForm)()->assertSee('Choose files or drop them here')->assertSee('Choose a file or drop it here');

    ($this->uploadForm)('text="Your best photos"')->assertSee('Your best photos');
});
