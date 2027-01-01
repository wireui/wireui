<?php

namespace WireUi\Components\Alert\WireUi\Color;

use WireUi\Enum\Packs\Color;
use WireUi\Support\ComponentPack;

class Flat extends ComponentPack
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
                'iconColor' => 'text-primary-800 dark:text-primary-200',
                'text' => 'text-primary-800 dark:text-primary-200',
                'background' => 'bg-primary-50 dark:bg-primary-900/70',
            ],
            Color::SECONDARY => [
                'icon' => 'information-circle',
                'iconColor' => 'text-secondary-800 dark:text-secondary-200',
                'text' => 'text-secondary-800 dark:text-secondary-200',
                'background' => 'bg-secondary-50 dark:bg-secondary-900/70',
            ],
            Color::POSITIVE => [
                'icon' => 'check-circle',
                'iconColor' => 'text-positive-800 dark:text-positive-200',
                'text' => 'text-positive-800 dark:text-positive-200',
                'background' => 'bg-positive-50 dark:bg-positive-900/70',
            ],
            Color::NEGATIVE => [
                'icon' => 'x-circle',
                'iconColor' => 'text-negative-800 dark:text-negative-200',
                'text' => 'text-negative-800 dark:text-negative-200',
                'background' => 'bg-negative-50 dark:bg-negative-900/70',
            ],
            Color::WARNING => [
                'icon' => 'exclamation-triangle',
                'iconColor' => 'text-warning-800 dark:text-warning-200',
                'text' => 'text-warning-800 dark:text-warning-200',
                'background' => 'bg-warning-50 dark:bg-warning-900/70',
            ],
            Color::INFO => [
                'icon' => 'information-circle',
                'iconColor' => 'text-info-800 dark:text-info-200',
                'text' => 'text-info-800 dark:text-info-200',
                'background' => 'bg-info-50 dark:bg-info-900/70',
            ],
            Color::SLATE => [
                'icon' => 'bell',
                'iconColor' => 'text-slate-800 dark:text-slate-200',
                'text' => 'text-slate-800 dark:text-slate-200',
                'background' => 'bg-slate-50 dark:bg-slate-900/70',
            ],
            Color::GRAY => [
                'icon' => 'bell',
                'iconColor' => 'text-gray-800 dark:text-gray-200',
                'text' => 'text-gray-800 dark:text-gray-200',
                'background' => 'bg-gray-50 dark:bg-gray-900/70',
            ],
            Color::ZINC => [
                'icon' => 'bell',
                'iconColor' => 'text-zinc-800 dark:text-zinc-200',
                'text' => 'text-zinc-800 dark:text-zinc-200',
                'background' => 'bg-zinc-50 dark:bg-zinc-900/70',
            ],
            Color::NEUTRAL => [
                'icon' => 'bell',
                'iconColor' => 'text-neutral-800 dark:text-neutral-200',
                'text' => 'text-neutral-800 dark:text-neutral-200',
                'background' => 'bg-neutral-50 dark:bg-neutral-900/70',
            ],
            Color::STONE => [
                'icon' => 'bell',
                'iconColor' => 'text-stone-800 dark:text-stone-200',
                'text' => 'text-stone-800 dark:text-stone-200',
                'background' => 'bg-stone-50 dark:bg-stone-900/70',
            ],
            Color::RED => [
                'icon' => 'bell',
                'iconColor' => 'text-red-800 dark:text-red-200',
                'text' => 'text-red-800 dark:text-red-200',
                'background' => 'bg-red-50 dark:bg-red-900/70',
            ],
            Color::ORANGE => [
                'icon' => 'bell',
                'iconColor' => 'text-orange-800 dark:text-orange-200',
                'text' => 'text-orange-800 dark:text-orange-200',
                'background' => 'bg-orange-50 dark:bg-orange-900/70',
            ],
            Color::YELLOW => [
                'icon' => 'bell',
                'iconColor' => 'text-yellow-800 dark:text-yellow-200',
                'text' => 'text-yellow-800 dark:text-yellow-200',
                'background' => 'bg-yellow-50 dark:bg-yellow-900/70',
            ],
            Color::AMBER => [
                'icon' => 'bell',
                'iconColor' => 'text-amber-800 dark:text-amber-200',
                'text' => 'text-amber-800 dark:text-amber-200',
                'background' => 'bg-amber-50 dark:bg-amber-900/70',
            ],
            Color::LIME => [
                'icon' => 'bell',
                'iconColor' => 'text-lime-800 dark:text-lime-200',
                'text' => 'text-lime-800 dark:text-lime-200',
                'background' => 'bg-lime-50 dark:bg-lime-900/70',
            ],
            Color::GREEN => [
                'icon' => 'bell',
                'iconColor' => 'text-green-800 dark:text-green-200',
                'text' => 'text-green-800 dark:text-green-200',
                'background' => 'bg-green-50 dark:bg-green-900/70',
            ],
            Color::EMERALD => [
                'icon' => 'bell',
                'iconColor' => 'text-emerald-800 dark:text-emerald-200',
                'text' => 'text-emerald-800 dark:text-emerald-200',
                'background' => 'bg-emerald-50 dark:bg-emerald-900/70',
            ],
            Color::TEAL => [
                'icon' => 'bell',
                'iconColor' => 'text-teal-800 dark:text-teal-200',
                'text' => 'text-teal-800 dark:text-teal-200',
                'background' => 'bg-teal-50 dark:bg-teal-900/70',
            ],
            Color::CYAN => [
                'icon' => 'bell',
                'iconColor' => 'text-cyan-800 dark:text-cyan-200',
                'text' => 'text-cyan-800 dark:text-cyan-200',
                'background' => 'bg-cyan-50 dark:bg-cyan-900/70',
            ],
            Color::SKY => [
                'icon' => 'bell',
                'iconColor' => 'text-sky-800 dark:text-sky-200',
                'text' => 'text-sky-800 dark:text-sky-200',
                'background' => 'bg-sky-50 dark:bg-sky-900/70',
            ],
            Color::BLUE => [
                'icon' => 'bell',
                'iconColor' => 'text-blue-800 dark:text-blue-200',
                'text' => 'text-blue-800 dark:text-blue-200',
                'background' => 'bg-blue-50 dark:bg-blue-900/70',
            ],
            Color::INDIGO => [
                'icon' => 'bell',
                'iconColor' => 'text-indigo-800 dark:text-indigo-200',
                'text' => 'text-indigo-800 dark:text-indigo-200',
                'background' => 'bg-indigo-50 dark:bg-indigo-900/70',
            ],
            Color::VIOLET => [
                'icon' => 'bell',
                'iconColor' => 'text-violet-800 dark:text-violet-200',
                'text' => 'text-violet-800 dark:text-violet-200',
                'background' => 'bg-violet-50 dark:bg-violet-900/70',
            ],
            Color::PURPLE => [
                'icon' => 'bell',
                'iconColor' => 'text-purple-800 dark:text-purple-200',
                'text' => 'text-purple-800 dark:text-purple-200',
                'background' => 'bg-purple-50 dark:bg-purple-900/70',
            ],
            Color::FUCHSIA => [
                'icon' => 'bell',
                'iconColor' => 'text-fuchsia-800 dark:text-fuchsia-200',
                'text' => 'text-fuchsia-800 dark:text-fuchsia-200',
                'background' => 'bg-fuchsia-50 dark:bg-fuchsia-900/70',
            ],
            Color::PINK => [
                'icon' => 'bell',
                'iconColor' => 'text-pink-800 dark:text-pink-200',
                'text' => 'text-pink-800 dark:text-pink-200',
                'background' => 'bg-pink-50 dark:bg-pink-900/70',
            ],
            Color::ROSE => [
                'icon' => 'bell',
                'iconColor' => 'text-rose-800 dark:text-rose-200',
                'text' => 'text-rose-800 dark:text-rose-200',
                'background' => 'bg-rose-50 dark:bg-rose-900/70',
            ],
        ];
    }
}
