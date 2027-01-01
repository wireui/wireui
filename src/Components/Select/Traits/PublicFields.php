<?php

namespace WireUi\Components\Select\Traits;

trait PublicFields
{
    protected function publicFields(mixed $option): array
    {
        // WHY: the array cast also returns private and protected properties, with a null byte in their names
        return array_filter(
            (array) $option,
            fn (int|string $field): bool => ! str_contains((string) $field, "\0"),
            ARRAY_FILTER_USE_KEY,
        );
    }
}
