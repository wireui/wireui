<?php

namespace WireUi\Http\Controllers;

use Illuminate\Support\Facades\Blade;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use WireUi\Components\Icon\Index as Icon;
use WireUi\Facades\WireUi;

class IconsController extends Controller
{
    public function __invoke(?string $variant, string $icon): Response
    {
        try {
            return response($this->render($variant, WireUi::icon($icon)))
                ->withHeaders([
                    'Content-Type' => 'image/svg+xml; charset=utf-8',
                    'Cache-Control' => 'public, only-if-cached, max-age=31536000',
                ]);
        } catch (Throwable $exception) {
            if ($this->shouldReportException($exception)) {
                report($exception);
            }

            abort(Response::HTTP_NOT_FOUND, "Icon \"{$icon}\" for variant \"{$variant}\" was not found.");
        }
    }

    private function render(string $variant, string $icon): string
    {
        if (! is_a(config('wireui.components.icon.class'), Icon::class, allow_string: true)) {
            return Blade::render('<x-dynamic-component :component="WireUi::component(\'icon\')" :name="$icon" />', ['icon' => $icon]);
        }

        $component = new Icon(name: $icon, variant: $variant);

        return view($component->render()->name(), ['attributes' => null])->render();
    }

    private function shouldReportException(Throwable $exception): bool
    {
        return $exception instanceof InvalidArgumentException
            && ! str_starts_with($exception->getMessage(), 'View')
            && ! str_ends_with($exception->getMessage(), 'not found.');
    }
}
