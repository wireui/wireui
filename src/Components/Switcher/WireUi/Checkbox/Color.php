<?php

namespace WireUi\Components\Switcher\WireUi\Checkbox;

use Illuminate\Support\Arr;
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
            Packs\Color::PRIMARY => Arr::toCssClasses([
                'border-secondary-300 text-primary-600 focus:ring-primary-600 focus:border-primary-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-primary-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-primary-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::SECONDARY => Arr::toCssClasses([
                'border-secondary-300 text-secondary-600 focus:ring-secondary-600 focus:border-secondary-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-secondary-600',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::POSITIVE => Arr::toCssClasses([
                'border-secondary-300 text-positive-600 focus:ring-positive-600 focus:border-positive-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-positive-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-positive-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::NEGATIVE => Arr::toCssClasses([
                'border-secondary-300 text-negative-600 focus:ring-negative-600 focus:border-negative-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-negative-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-negative-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::WARNING => Arr::toCssClasses([
                'border-secondary-300 text-warning-600 focus:ring-warning-600 focus:border-warning-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-warning-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-warning-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::INFO => Arr::toCssClasses([
                'border-secondary-300 text-info-600 focus:ring-info-600 focus:border-info-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-info-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-info-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::SLATE => Arr::toCssClasses([
                'border-secondary-300 text-slate-600 focus:ring-slate-600 focus:border-slate-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-slate-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-slate-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::GRAY => Arr::toCssClasses([
                'border-secondary-300 text-gray-600 focus:ring-gray-600 focus:border-gray-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-gray-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-gray-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::ZINC => Arr::toCssClasses([
                'border-secondary-300 text-zinc-600 focus:ring-zinc-600 focus:border-zinc-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-zinc-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-zinc-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::NEUTRAL => Arr::toCssClasses([
                'border-secondary-300 text-neutral-600 focus:ring-neutral-600 focus:border-neutral-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-neutral-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-neutral-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::STONE => Arr::toCssClasses([
                'border-secondary-300 text-stone-600 focus:ring-stone-600 focus:border-stone-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-stone-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-stone-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::RED => Arr::toCssClasses([
                'border-secondary-300 text-red-600 focus:ring-red-600 focus:border-red-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-red-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-red-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::ORANGE => Arr::toCssClasses([
                'border-secondary-300 text-orange-600 focus:ring-orange-600 focus:border-orange-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-orange-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-orange-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::YELLOW => Arr::toCssClasses([
                'border-secondary-300 text-yellow-600 focus:ring-yellow-600 focus:border-yellow-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-yellow-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-yellow-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::AMBER => Arr::toCssClasses([
                'border-secondary-300 text-amber-600 focus:ring-amber-600 focus:border-amber-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-amber-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-amber-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::LIME => Arr::toCssClasses([
                'border-secondary-300 text-lime-600 focus:ring-lime-600 focus:border-lime-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-lime-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-lime-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::GREEN => Arr::toCssClasses([
                'border-secondary-300 text-green-600 focus:ring-green-600 focus:border-green-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-green-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-green-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::EMERALD => Arr::toCssClasses([
                'border-secondary-300 text-emerald-600 focus:ring-emerald-600 focus:border-emerald-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-emerald-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-emerald-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::TEAL => Arr::toCssClasses([
                'border-secondary-300 text-teal-600 focus:ring-teal-600 focus:border-teal-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-teal-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-teal-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::CYAN => Arr::toCssClasses([
                'border-secondary-300 text-cyan-600 focus:ring-cyan-600 focus:border-cyan-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-cyan-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-cyan-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::SKY => Arr::toCssClasses([
                'border-secondary-300 text-sky-600 focus:ring-sky-600 focus:border-sky-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-sky-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-sky-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::BLUE => Arr::toCssClasses([
                'border-secondary-300 text-blue-600 focus:ring-blue-600 focus:border-blue-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-blue-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-blue-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::INDIGO => Arr::toCssClasses([
                'border-secondary-300 text-indigo-600 focus:ring-indigo-600 focus:border-indigo-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-indigo-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-indigo-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::VIOLET => Arr::toCssClasses([
                'border-secondary-300 text-violet-600 focus:ring-violet-600 focus:border-violet-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-violet-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-violet-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::PURPLE => Arr::toCssClasses([
                'border-secondary-300 text-purple-600 focus:ring-purple-600 focus:border-purple-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-purple-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-purple-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::FUCHSIA => Arr::toCssClasses([
                'border-secondary-300 text-fuchsia-600 focus:ring-fuchsia-600 focus:border-fuchsia-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-fuchsia-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-fuchsia-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::PINK => Arr::toCssClasses([
                'border-secondary-300 text-pink-600 focus:ring-pink-600 focus:border-pink-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-pink-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-pink-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
            Packs\Color::ROSE => Arr::toCssClasses([
                'border-secondary-300 text-rose-600 focus:ring-rose-600 focus:border-rose-400',
                'dark:border-secondary-500 dark:checked:border-secondary-600 dark:focus:ring-rose-800',
                'dark:focus:border-secondary-500 dark:bg-secondary-600 dark:checked:bg-rose-800 dark:text-secondary-600',
                'dark:focus:ring-offset-secondary-800',
            ]),
        ];
    }
}
