<?php

namespace WireUi\Components\Tags;

use Illuminate\Contracts\View\View;
use WireUi\Attributes\Process;
use WireUi\Traits\Components\InteractsWithWrapper;
use WireUi\View\WireUiComponent;

class Index extends WireUiComponent
{
    use InteractsWithWrapper;

    protected array $props = [
        'max' => null,
    ];

    protected function include(): array
    {
        return ['cy', 'id', 'dusk', 'disabled', 'readonly', 'placeholder'];
    }

    #[Process()]
    protected function process(): void
    {
        if (is_array($this->value)) {
            $this->value = json_encode($this->value);
        }

        $this->setVariables('value');
    }

    protected function blade(): View
    {
        return view('wireui-tags::index');
    }
}
