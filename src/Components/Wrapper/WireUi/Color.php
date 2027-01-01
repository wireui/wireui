<?php

namespace WireUi\Components\Wrapper\WireUi;

use WireUi\Enum\Packs;
use WireUi\Support\ComponentPack;

class Color extends ComponentPack
{
    protected function default(): string
    {
        return config('wireui.style.color') ?? Packs\Color::PRIMARY;
    }

    public function all(): array
    {
        return [
            Packs\Color::PRIMARY => [
                'input' => 'focus-within:ring-primary-600',
                'prepend' => 'input-focus:text-primary-500',
                'append' => 'input-focus:text-primary-500',
            ],
            Packs\Color::SECONDARY => [
                'input' => 'focus-within:ring-secondary-600',
                'prepend' => 'input-focus:text-secondary-500',
                'append' => 'input-focus:text-secondary-500',
            ],
            Packs\Color::POSITIVE => [
                'input' => 'focus-within:ring-positive-600',
                'prepend' => 'input-focus:text-positive-500',
                'append' => 'input-focus:text-positive-500',
            ],
            Packs\Color::NEGATIVE => [
                'input' => 'focus-within:ring-negative-600',
                'prepend' => 'input-focus:text-negative-500',
                'append' => 'input-focus:text-negative-500',
            ],
            Packs\Color::WARNING => [
                'input' => 'focus-within:ring-warning-600',
                'prepend' => 'input-focus:text-warning-500',
                'append' => 'input-focus:text-warning-500',
            ],
            Packs\Color::INFO => [
                'input' => 'focus-within:ring-info-600',
                'prepend' => 'input-focus:text-info-500',
                'append' => 'input-focus:text-info-500',
            ],
            Packs\Color::SLATE => [
                'input' => 'focus-within:ring-slate-600',
                'prepend' => 'input-focus:text-slate-500',
                'append' => 'input-focus:text-slate-500',
            ],
            Packs\Color::GRAY => [
                'input' => 'focus-within:ring-gray-600',
                'prepend' => 'input-focus:text-gray-500',
                'append' => 'input-focus:text-gray-500',
            ],
            Packs\Color::ZINC => [
                'input' => 'focus-within:ring-zinc-600',
                'prepend' => 'input-focus:text-zinc-500',
                'append' => 'input-focus:text-zinc-500',
            ],
            Packs\Color::NEUTRAL => [
                'input' => 'focus-within:ring-neutral-600',
                'prepend' => 'input-focus:text-neutral-500',
                'append' => 'input-focus:text-neutral-500',
            ],
            Packs\Color::STONE => [
                'input' => 'focus-within:ring-stone-600',
                'prepend' => 'input-focus:text-stone-500',
                'append' => 'input-focus:text-stone-500',
            ],
            Packs\Color::RED => [
                'input' => 'focus-within:ring-red-600',
                'prepend' => 'input-focus:text-red-500',
                'append' => 'input-focus:text-red-500',
            ],
            Packs\Color::ORANGE => [
                'input' => 'focus-within:ring-orange-600',
                'prepend' => 'input-focus:text-orange-500',
                'append' => 'input-focus:text-orange-500',
            ],
            Packs\Color::YELLOW => [
                'input' => 'focus-within:ring-yellow-600',
                'prepend' => 'input-focus:text-yellow-500',
                'append' => 'input-focus:text-yellow-500',
            ],
            Packs\Color::AMBER => [
                'input' => 'focus-within:ring-amber-600',
                'prepend' => 'input-focus:text-amber-500',
                'append' => 'input-focus:text-amber-500',
            ],
            Packs\Color::LIME => [
                'input' => 'focus-within:ring-lime-600',
                'prepend' => 'input-focus:text-lime-500',
                'append' => 'input-focus:text-lime-500',
            ],
            Packs\Color::GREEN => [
                'input' => 'focus-within:ring-green-600',
                'prepend' => 'input-focus:text-green-500',
                'append' => 'input-focus:text-green-500',
            ],
            Packs\Color::EMERALD => [
                'input' => 'focus-within:ring-emerald-600',
                'prepend' => 'input-focus:text-emerald-500',
                'append' => 'input-focus:text-emerald-500',
            ],
            Packs\Color::TEAL => [
                'input' => 'focus-within:ring-teal-600',
                'prepend' => 'input-focus:text-teal-500',
                'append' => 'input-focus:text-teal-500',
            ],
            Packs\Color::CYAN => [
                'input' => 'focus-within:ring-cyan-600',
                'prepend' => 'input-focus:text-cyan-500',
                'append' => 'input-focus:text-cyan-500',
            ],
            Packs\Color::SKY => [
                'input' => 'focus-within:ring-sky-600',
                'prepend' => 'input-focus:text-sky-500',
                'append' => 'input-focus:text-sky-500',
            ],
            Packs\Color::BLUE => [
                'input' => 'focus-within:ring-blue-600',
                'prepend' => 'input-focus:text-blue-500',
                'append' => 'input-focus:text-blue-500',
            ],
            Packs\Color::INDIGO => [
                'input' => 'focus-within:ring-indigo-600',
                'prepend' => 'input-focus:text-indigo-500',
                'append' => 'input-focus:text-indigo-500',
            ],
            Packs\Color::VIOLET => [
                'input' => 'focus-within:ring-violet-600',
                'prepend' => 'input-focus:text-violet-500',
                'append' => 'input-focus:text-violet-500',
            ],
            Packs\Color::PURPLE => [
                'input' => 'focus-within:ring-purple-600',
                'prepend' => 'input-focus:text-purple-500',
                'append' => 'input-focus:text-purple-500',
            ],
            Packs\Color::FUCHSIA => [
                'input' => 'focus-within:ring-fuchsia-600',
                'prepend' => 'input-focus:text-fuchsia-500',
                'append' => 'input-focus:text-fuchsia-500',
            ],
            Packs\Color::PINK => [
                'input' => 'focus-within:ring-pink-600',
                'prepend' => 'input-focus:text-pink-500',
                'append' => 'input-focus:text-pink-500',
            ],
            Packs\Color::ROSE => [
                'input' => 'focus-within:ring-rose-600',
                'prepend' => 'input-focus:text-rose-500',
                'append' => 'input-focus:text-rose-500',
            ],
        ];
    }
}
