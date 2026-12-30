<?php

namespace WireUi\Traits\Components;

use Illuminate\View\Compilers\BladeCompiler;
use WireUi\Attributes\Mount;

trait InteractsWithForm
{
    #[Mount(10)]
    protected function mountForm(array &$data): void
    {
        $this->injectModel();

        $this->mergeAttributes($data);
    }

    private function formAttributes(): array
    {
        return ['id', 'name', 'value', 'disabled', 'readonly', 'required'];
    }

    private function getValue(mixed $name): mixed
    {
        $value = $this->attributes->get('value');

        $old = $name ? old($name, $value) : $value;

        return $old === $value ? $value : BladeCompiler::sanitizeComponentAttribute($old);
    }

    private function mergeAttributes(array &$data): void
    {
        collect($this->formAttributes())->each(function (string $attribute) use (&$data) {
            $value = $this->attributes->get($attribute);

            // WHY: the attribute bag holds escaped text, and the views escape this variable again
            if ($attribute === 'value' && is_string($value)) {
                $value = htmlspecialchars_decode($value);
            }

            $this->{$attribute} = $value;

            data_set($data, $attribute, $value);
        });
    }

    private function injectModel(): void
    {
        /** @var string|null $model */
        $model = $this->attributes->wire('model')->value();

        if (! $model) {
            /** @var Attribute|null $xModel */
            $xModel = $this->attributes->attribute('x-model');

            $model = $xModel?->expression();
        }

        /** @var ?string $name */
        $name = $this->attributes->get('name', $model);

        if ($this->attributes->missing('id') && $name) {
            $this->attributes->offsetSet('id', $name);
        }

        if ($this->attributes->missing('name') && $model) {
            $this->attributes->offsetSet('name', $model);
        }

        if ($this->attributes->missing('disabled') && $name) {
            $this->attributes->offsetSet('disabled', false);
        }

        if ($this->attributes->missing('readonly') && $name) {
            $this->attributes->offsetSet('readonly', false);
        }

        if ($this->attributes->missing('required') && $name) {
            $this->attributes->offsetSet('required', false);
        }

        $this->attributes->offsetSet('value', $this->getValue($name));
    }
}
