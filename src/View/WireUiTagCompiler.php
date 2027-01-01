<?php

namespace WireUi\View;

use Illuminate\View\Compilers\ComponentTagCompiler;

class WireUiTagCompiler extends ComponentTagCompiler
{
    public function compile($value)
    {
        return $this->compileWireUiSelfClosingTags($value);
    }

    private function compileWireUiSelfClosingTags($value)
    {
        $pattern = '/<\s*wireui\:(scripts|styles)(?:\s+:absolute="([^"]+)")?\s*\/?>/';

        return preg_replace_callback($pattern, function (array $matches) {
            $element = '<script>throw new Error("Wrong <wireui:scripts /> usage. It should be <wireui:scripts />")</script>';

            $absolute = $matches[2] ?? '';

            if ($matches[1] === 'scripts') {
                $element = "{!! WireUi::directives()->scripts({$absolute}) !!}";
            }

            if ($matches[1] === 'styles') {
                $element = "{!! WireUi::directives()->styles({$absolute}) !!}";
            }

            return $element;
        }, $value);
    }
}
