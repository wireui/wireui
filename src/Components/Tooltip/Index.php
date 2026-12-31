<?php

namespace WireUi\Components\Tooltip;

use Illuminate\Contracts\View\View;
use WireUi\View\WireUiComponent;

class Index extends WireUiComponent
{
    protected array $props = [
        'delay' => 0,
        'text' => null,
        'position' => 'top',
    ];

    protected function blade(): View
    {
        return view('wireui-tooltip::index');
    }
}
