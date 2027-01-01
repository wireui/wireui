<?php

namespace WireUi\Components\Wrapper\WireUi;

use WireUi\Enum\Packs;
use WireUi\Support\ComponentPack;

class Rounded extends ComponentPack
{
    protected function default(): string
    {
        return config('wireui.style.rounded') ?? Packs\Rounded::BASE;
    }

    public function all(): array
    {
        return [
            Packs\Rounded::NONE => [
                'input' => 'rounded-none',
                'prepend' => 'rounded-none',
                'append' => 'rounded-none',
            ],
            Packs\Rounded::XS => [
                'input' => 'rounded-xs',
                'prepend' => 'rounded-s-xs',
                'append' => 'rounded-e-xs',
            ],
            Packs\Rounded::SM => [
                'input' => 'rounded-sm',
                'prepend' => 'rounded-s-sm',
                'append' => 'rounded-e-sm',
            ],
            Packs\Rounded::BASE => [
                'input' => 'rounded-sm',
                'prepend' => 'rounded-s-sm',
                'append' => 'rounded-e-sm',
            ],
            Packs\Rounded::MD => [
                'input' => 'rounded-md',
                'prepend' => 'rounded-s-md',
                'append' => 'rounded-e-md',
            ],
            Packs\Rounded::LG => [
                'input' => 'rounded-lg',
                'prepend' => 'rounded-s-lg',
                'append' => 'rounded-e-lg',
            ],
            Packs\Rounded::XL => [
                'input' => 'rounded-xl',
                'prepend' => 'rounded-s-xl',
                'append' => 'rounded-e-xl',
            ],
            Packs\Rounded::XL2 => [
                'input' => 'rounded-2xl',
                'prepend' => 'rounded-s-2xl',
                'append' => 'rounded-e-2xl',
            ],
            Packs\Rounded::XL3 => [
                'input' => 'rounded-3xl',
                'prepend' => 'rounded-s-3xl',
                'append' => 'rounded-e-3xl',
            ],
            Packs\Rounded::FULL => [
                'input' => 'rounded-full',
                'prepend' => 'rounded-s-full',
                'append' => 'rounded-e-full',
            ],
        ];
    }
}
