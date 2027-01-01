<?php

namespace WireUi\Components\Modal;

use Illuminate\Contracts\View\View;
use WireUi\Attributes\Process;
use WireUi\View\WireUiComponent;

class Card extends WireUiComponent
{
    protected string $cardClasses = '';

    protected array $props = [
        'persistent' => false,
        'spacing' => null,
        'fullscreen' => false,
        'hide-close' => false,
    ];

    #[Process()]
    protected function process(): void
    {
        $breakpoint = data_get($this->fullscreenBreakpoints(), (string) $this->fullscreen);

        if ($breakpoint) {
            $this->spacing = trim(($this->spacing ?? 'p-4')." {$breakpoint['modal']}");
        }

        if ($this->fullscreen && ! $breakpoint) {
            $this->spacing = 'p-0';
        }

        $this->cardClasses = match (true) {
            (bool) $breakpoint => $breakpoint['card'],
            (bool) $this->fullscreen => 'min-h-screen',
            default => '',
        };

        $this->setVariables('cardClasses');
    }

    private function fullscreenBreakpoints(): array
    {
        return [
            'sm' => [
                'card' => 'max-sm:min-h-screen',
                'modal' => 'max-sm:p-0! max-sm:!p-0 max-sm:max-w-none! max-sm:!max-w-none',
            ],
            'md' => [
                'card' => 'max-md:min-h-screen',
                'modal' => 'max-md:p-0! max-md:!p-0 max-md:max-w-none! max-md:!max-w-none',
            ],
            'lg' => [
                'card' => 'max-lg:min-h-screen',
                'modal' => 'max-lg:p-0! max-lg:!p-0 max-lg:max-w-none! max-lg:!max-w-none',
            ],
            'xl' => [
                'card' => 'max-xl:min-h-screen',
                'modal' => 'max-xl:p-0! max-xl:!p-0 max-xl:max-w-none! max-xl:!max-w-none',
            ],
        ];
    }

    public function blade(): View
    {
        return view('wireui-modal::card');
    }
}
