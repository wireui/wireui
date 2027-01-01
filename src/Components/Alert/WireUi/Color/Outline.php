<?php

namespace WireUi\Components\Alert\WireUi\Color;

use WireUi\Enum\Packs\Color;
use WireUi\Support\ComponentPack;

class Outline extends ComponentPack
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
                'iconColor' => 'text-primary-800 dark:text-primary-600',
                'text' => 'text-primary-800 dark:text-primary-600',
                'border' => 'border border-primary-600',
                'background' => 'bg-transparent',
            ],
            Color::SECONDARY => [
                'icon' => 'information-circle',
                'iconColor' => 'text-secondary-800 dark:text-secondary-600',
                'text' => 'text-secondary-800 dark:text-secondary-600',
                'border' => 'border border-secondary-600',
                'background' => 'bg-transparent',
            ],
            Color::POSITIVE => [
                'icon' => 'check-circle',
                'iconColor' => 'text-positive-800 dark:text-positive-600',
                'text' => 'text-positive-800 dark:text-positive-600',
                'border' => 'border border-positive-600',
                'background' => 'bg-transparent',
            ],
            Color::NEGATIVE => [
                'icon' => 'x-circle',
                'iconColor' => 'text-negative-800 dark:text-negative-600',
                'text' => 'text-negative-800 dark:text-negative-600',
                'border' => 'border border-negative-600',
                'background' => 'bg-transparent',
            ],
            Color::WARNING => [
                'icon' => 'exclamation-triangle',
                'iconColor' => 'text-warning-800 dark:text-warning-600',
                'text' => 'text-warning-800 dark:text-warning-600',
                'border' => 'border border-warning-600',
                'background' => 'bg-transparent',
            ],
            Color::INFO => [
                'icon' => 'information-circle',
                'iconColor' => 'text-info-800 dark:text-info-600',
                'text' => 'text-info-800 dark:text-info-600',
                'border' => 'border border-info-600',
                'background' => 'bg-transparent',
            ],
            Color::SLATE => [
                'icon' => 'bell',
                'iconColor' => 'text-slate-800 dark:text-slate-600',
                'text' => 'text-slate-800 dark:text-slate-600',
                'border' => 'border border-slate-600',
                'background' => 'bg-transparent',
            ],
            Color::GRAY => [
                'icon' => 'bell',
                'iconColor' => 'text-gray-800 dark:text-gray-600',
                'text' => 'text-gray-800 dark:text-gray-600',
                'border' => 'border border-gray-600',
                'background' => 'bg-transparent',
            ],
            Color::ZINC => [
                'icon' => 'bell',
                'iconColor' => 'text-zinc-800 dark:text-zinc-600',
                'text' => 'text-zinc-800 dark:text-zinc-600',
                'border' => 'border border-zinc-600',
                'background' => 'bg-transparent',
            ],
            Color::NEUTRAL => [
                'icon' => 'bell',
                'iconColor' => 'text-neutral-800 dark:text-neutral-600',
                'text' => 'text-neutral-800 dark:text-neutral-600',
                'border' => 'border border-neutral-600',
                'background' => 'bg-transparent',
            ],
            Color::STONE => [
                'icon' => 'bell',
                'iconColor' => 'text-stone-800 dark:text-stone-600',
                'text' => 'text-stone-800 dark:text-stone-600',
                'border' => 'border border-stone-600',
                'background' => 'bg-transparent',
            ],
            Color::RED => [
                'icon' => 'bell',
                'iconColor' => 'text-red-800 dark:text-red-600',
                'text' => 'text-red-800 dark:text-red-600',
                'border' => 'border border-red-600',
                'background' => 'bg-transparent',
            ],
            Color::ORANGE => [
                'icon' => 'bell',
                'iconColor' => 'text-orange-800 dark:text-orange-600',
                'text' => 'text-orange-800 dark:text-orange-600',
                'border' => 'border border-orange-600',
                'background' => 'bg-transparent',
            ],
            Color::YELLOW => [
                'icon' => 'bell',
                'iconColor' => 'text-yellow-800 dark:text-yellow-600',
                'text' => 'text-yellow-800 dark:text-yellow-600',
                'border' => 'border border-yellow-600',
                'background' => 'bg-transparent',
            ],
            Color::AMBER => [
                'icon' => 'bell',
                'iconColor' => 'text-amber-800 dark:text-amber-600',
                'text' => 'text-amber-800 dark:text-amber-600',
                'border' => 'border border-amber-600',
                'background' => 'bg-transparent',
            ],
            Color::LIME => [
                'icon' => 'bell',
                'iconColor' => 'text-lime-800 dark:text-lime-600',
                'text' => 'text-lime-800 dark:text-lime-600',
                'border' => 'border border-lime-600',
                'background' => 'bg-transparent',
            ],
            Color::GREEN => [
                'icon' => 'bell',
                'iconColor' => 'text-green-800 dark:text-green-600',
                'text' => 'text-green-800 dark:text-green-600',
                'border' => 'border border-green-600',
                'background' => 'bg-transparent',
            ],
            Color::EMERALD => [
                'icon' => 'bell',
                'iconColor' => 'text-emerald-800 dark:text-emerald-600',
                'text' => 'text-emerald-800 dark:text-emerald-600',
                'border' => 'border border-emerald-600',
                'background' => 'bg-transparent',
            ],
            Color::TEAL => [
                'icon' => 'bell',
                'iconColor' => 'text-teal-800 dark:text-teal-600',
                'text' => 'text-teal-800 dark:text-teal-600',
                'border' => 'border border-teal-600',
                'background' => 'bg-transparent',
            ],
            Color::CYAN => [
                'icon' => 'bell',
                'iconColor' => 'text-cyan-800 dark:text-cyan-600',
                'text' => 'text-cyan-800 dark:text-cyan-600',
                'border' => 'border border-cyan-600',
                'background' => 'bg-transparent',
            ],
            Color::SKY => [
                'icon' => 'bell',
                'iconColor' => 'text-sky-800 dark:text-sky-600',
                'text' => 'text-sky-800 dark:text-sky-600',
                'border' => 'border border-sky-600',
                'background' => 'bg-transparent',
            ],
            Color::BLUE => [
                'icon' => 'bell',
                'iconColor' => 'text-blue-800 dark:text-blue-600',
                'text' => 'text-blue-800 dark:text-blue-600',
                'border' => 'border border-blue-600',
                'background' => 'bg-transparent',
            ],
            Color::INDIGO => [
                'icon' => 'bell',
                'iconColor' => 'text-indigo-800 dark:text-indigo-600',
                'text' => 'text-indigo-800 dark:text-indigo-600',
                'border' => 'border border-indigo-600',
                'background' => 'bg-transparent',
            ],
            Color::VIOLET => [
                'icon' => 'bell',
                'iconColor' => 'text-violet-800 dark:text-violet-600',
                'text' => 'text-violet-800 dark:text-violet-600',
                'border' => 'border border-violet-600',
                'background' => 'bg-transparent',
            ],
            Color::PURPLE => [
                'icon' => 'bell',
                'iconColor' => 'text-purple-800 dark:text-purple-600',
                'text' => 'text-purple-800 dark:text-purple-600',
                'border' => 'border border-purple-600',
                'background' => 'bg-transparent',
            ],
            Color::FUCHSIA => [
                'icon' => 'bell',
                'iconColor' => 'text-fuchsia-800 dark:text-fuchsia-600',
                'text' => 'text-fuchsia-800 dark:text-fuchsia-600',
                'border' => 'border border-fuchsia-600',
                'background' => 'bg-transparent',
            ],
            Color::PINK => [
                'icon' => 'bell',
                'iconColor' => 'text-pink-800 dark:text-pink-600',
                'text' => 'text-pink-800 dark:text-pink-600',
                'border' => 'border border-pink-600',
                'background' => 'bg-transparent',
            ],
            Color::ROSE => [
                'icon' => 'bell',
                'iconColor' => 'text-rose-800 dark:text-rose-600',
                'text' => 'text-rose-800 dark:text-rose-600',
                'border' => 'border border-rose-600',
                'background' => 'bg-transparent',
            ],
        ];
    }
}
