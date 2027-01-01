<?php

namespace WireUi\Components\Switcher\WireUi\Toggle;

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
                'bg-secondary-200 peer-checked:bg-primary-600 peer-focus:ring-primary-600',
                'group-focus:ring-primary-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-primary-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-primary-800',
            ]),
            Packs\Color::SECONDARY => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-secondary-600 peer-focus:ring-secondary-600',
                'group-focus:ring-secondary-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-secondary-600 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-secondary-700',
            ]),
            Packs\Color::POSITIVE => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-positive-600 peer-focus:ring-positive-600',
                'group-focus:ring-positive-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-positive-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-positive-800',
            ]),
            Packs\Color::NEGATIVE => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-negative-600 peer-focus:ring-negative-600',
                'group-focus:ring-negative-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-negative-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-negative-800',
            ]),
            Packs\Color::WARNING => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-warning-600 peer-focus:ring-warning-600',
                'group-focus:ring-warning-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-warning-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-warning-800',
            ]),
            Packs\Color::INFO => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-info-600 peer-focus:ring-info-600',
                'group-focus:ring-info-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-info-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-info-800',
            ]),
            Packs\Color::SLATE => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-slate-600 peer-focus:ring-slate-600',
                'group-focus:ring-slate-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-slate-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-slate-800',
            ]),
            Packs\Color::GRAY => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-gray-600 peer-focus:ring-gray-600',
                'group-focus:ring-gray-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-gray-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-gray-800',
            ]),
            Packs\Color::ZINC => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-zinc-600 peer-focus:ring-zinc-600',
                'group-focus:ring-zinc-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-zinc-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-zinc-800',
            ]),
            Packs\Color::NEUTRAL => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-neutral-600 peer-focus:ring-neutral-600',
                'group-focus:ring-neutral-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-neutral-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-neutral-800',
            ]),
            Packs\Color::STONE => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-stone-600 peer-focus:ring-stone-600',
                'group-focus:ring-stone-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-stone-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-stone-800',
            ]),
            Packs\Color::RED => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-red-600 peer-focus:ring-red-600',
                'group-focus:ring-red-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-red-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-red-800',
            ]),
            Packs\Color::ORANGE => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-orange-600 peer-focus:ring-orange-600',
                'group-focus:ring-orange-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-orange-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-orange-800',
            ]),
            Packs\Color::YELLOW => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-yellow-600 peer-focus:ring-yellow-600',
                'group-focus:ring-yellow-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-yellow-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-yellow-800',
            ]),
            Packs\Color::AMBER => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-amber-600 peer-focus:ring-amber-600',
                'group-focus:ring-amber-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-amber-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-amber-800',
            ]),
            Packs\Color::LIME => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-lime-600 peer-focus:ring-lime-600',
                'group-focus:ring-lime-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-lime-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-lime-800',
            ]),
            Packs\Color::GREEN => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-green-600 peer-focus:ring-green-600',
                'group-focus:ring-green-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-green-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-green-800',
            ]),
            Packs\Color::EMERALD => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-emerald-600 peer-focus:ring-emerald-600',
                'group-focus:ring-emerald-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-emerald-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-emerald-800',
            ]),
            Packs\Color::TEAL => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-teal-600 peer-focus:ring-teal-600',
                'group-focus:ring-teal-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-teal-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-teal-800',
            ]),
            Packs\Color::CYAN => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-cyan-600 peer-focus:ring-cyan-600',
                'group-focus:ring-cyan-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-cyan-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-cyan-800',
            ]),
            Packs\Color::SKY => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-sky-600 peer-focus:ring-sky-600',
                'group-focus:ring-sky-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-sky-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-sky-800',
            ]),
            Packs\Color::BLUE => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-blue-600 peer-focus:ring-blue-600',
                'group-focus:ring-blue-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-blue-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-blue-800',
            ]),
            Packs\Color::INDIGO => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-indigo-600 peer-focus:ring-indigo-600',
                'group-focus:ring-indigo-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-indigo-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-indigo-800',
            ]),
            Packs\Color::VIOLET => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-violet-600 peer-focus:ring-violet-600',
                'group-focus:ring-violet-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-violet-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-violet-800',
            ]),
            Packs\Color::PURPLE => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-purple-600 peer-focus:ring-purple-600',
                'group-focus:ring-purple-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-purple-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-purple-800',
            ]),
            Packs\Color::FUCHSIA => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-fuchsia-600 peer-focus:ring-fuchsia-600',
                'group-focus:ring-fuchsia-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-fuchsia-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-fuchsia-800',
            ]),
            Packs\Color::PINK => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-pink-600 peer-focus:ring-pink-600',
                'group-focus:ring-pink-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-pink-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-pink-800',
            ]),
            Packs\Color::ROSE => Arr::toCssClasses([
                'bg-secondary-200 peer-checked:bg-rose-600 peer-focus:ring-rose-600',
                'group-focus:ring-rose-600 dark:group-focus:ring-secondary-600',
                'dark:peer-focus:ring-rose-800 dark:peer-focus:ring-offset-secondary-800',
                'dark:bg-secondary-600 dark:peer-checked:bg-rose-800',
            ]),
        ];
    }
}
