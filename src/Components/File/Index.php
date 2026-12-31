<?php

namespace WireUi\Components\File;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Number;
use InvalidArgumentException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use WireUi\Attributes\Process;
use WireUi\Traits\Components\InteractsWithErrors;
use WireUi\Traits\Components\InteractsWithWrapper;
use WireUi\View\WireUiComponent;

class Index extends WireUiComponent
{
    use InteractsWithErrors;
    use InteractsWithWrapper;

    public string $model = '';

    protected array $props = [
        'text' => null,
    ];

    protected function include(): array
    {
        return ['cy', 'id', 'dusk', 'accept', 'multiple', 'disabled', 'wire:model'];
    }

    #[Process()]
    protected function process(): void
    {
        $this->model = (string) $this->attributes->wire('model')->value();

        if (blank($this->model)) {
            throw new InvalidArgumentException('The file component needs a wire:model.');
        }

        $this->text ??= $this->attributes->get('multiple')
            ? trans('wireui::messages.file.choose_many')
            : trans('wireui::messages.file.choose');

        $this->setVariables(['model']);
    }

    /** @return Collection<int, TemporaryUploadedFile> */
    public function uploads(?Component $livewire): Collection
    {
        return collect(Arr::wrap(data_get($livewire, $this->model)))
            ->whereInstanceOf(TemporaryUploadedFile::class)
            ->values();
    }

    public function hasFileErrors(): bool
    {
        return $this->errors()->has("{$this->model}.*");
    }

    public function fileSize(TemporaryUploadedFile $file): string
    {
        return Number::fileSize($file->getSize(), maxPrecision: 1);
    }

    protected function blade(): View
    {
        return view('wireui-file::index');
    }
}
