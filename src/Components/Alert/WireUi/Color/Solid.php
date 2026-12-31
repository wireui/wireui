<?php

namespace WireUi\Components\Alert\WireUi\Color;

use WireUi\Enum\Packs\Color;
use WireUi\Support\ComponentPack;

class Solid extends ComponentPack
{
    protected function default(): string
    {
        return config('wireui.style.color') ?? Color::PRIMARY;
    }

    public function all(): array
    {
        return [
            Color::PRIMARY => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-primary-600 dark:bg-primary-600',
            ],
            Color::SECONDARY => [
                'icon' => 'information-circle',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-secondary-600 dark:bg-secondary-600',
            ],
            Color::POSITIVE => [
                'icon' => 'check-circle',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-positive-600 dark:bg-positive-600',
            ],
            Color::NEGATIVE => [
                'icon' => 'x-circle',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-negative-600 dark:bg-negative-600',
            ],
            Color::WARNING => [
                'icon' => 'exclamation-triangle',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-warning-600 dark:bg-warning-600',
            ],
            Color::INFO => [
                'icon' => 'information-circle',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-info-600 dark:bg-info-600',
            ],
            Color::BLUE => [
                'icon' => 'x-circle',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-blue-600 dark:bg-blue-600',
            ],
            Color::EMERALD => [
                'icon' => 'check-circle',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-emerald-600 dark:bg-emerald-600',
            ],
            Color::RED => [
                'icon' => 'x-circle',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-red-600 dark:bg-red-600',
            ],
            Color::SLATE => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-slate-600 dark:bg-slate-600',
            ],
            Color::GRAY => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-gray-600 dark:bg-gray-600',
            ],
            Color::ZINC => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-zinc-600 dark:bg-zinc-600',
            ],
            Color::NEUTRAL => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-neutral-600 dark:bg-neutral-600',
            ],
            Color::STONE => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-stone-600 dark:bg-stone-600',
            ],
            Color::RED => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-red-600 dark:bg-red-600',
            ],
            Color::ORANGE => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-orange-600 dark:bg-orange-600',
            ],
            Color::YELLOW => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-yellow-600 dark:bg-yellow-600',
            ],
            Color::AMBER => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-amber-600 dark:bg-amber-600',
            ],
            Color::LIME => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-lime-600 dark:bg-lime-600',
            ],
            Color::GREEN => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-green-600 dark:bg-green-600',
            ],
            Color::EMERALD => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-emerald-600 dark:bg-emerald-600',
            ],
            Color::TEAL => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-teal-600 dark:bg-teal-600',
            ],
            Color::CYAN => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-cyan-600 dark:bg-cyan-600',
            ],
            Color::SKY => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-sky-600 dark:bg-sky-600',
            ],
            Color::BLUE => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-blue-600 dark:bg-blue-600',
            ],
            Color::INDIGO => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-indigo-600 dark:bg-indigo-600',
            ],
            Color::VIOLET => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-violet-600 dark:bg-violet-600',
            ],
            Color::PURPLE => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-purple-600 dark:bg-purple-600',
            ],
            Color::FUCHSIA => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-fuchsia-600 dark:bg-fuchsia-600',
            ],
            Color::PINK => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-pink-600 dark:bg-pink-600',
            ],
            Color::ROSE => [
                'icon' => 'bell',
                'iconColor' => 'text-white dark:text-black',
                'text' => 'text-white dark:text-black',
                'background' => 'bg-rose-600 dark:bg-rose-600',
            ],
        ];
    }
}
