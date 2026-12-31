<?php

namespace Tests\Unit;

use Illuminate\View\Component;

class StrictIcon extends Component
{
    public function __construct(public string $name, public string $variant = 'regular') {}

    public function render(): string
    {
        return '<svg>{{ $name }} {{ $variant }}</svg>';
    }
}
