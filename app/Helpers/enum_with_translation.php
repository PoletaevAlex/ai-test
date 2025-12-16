<?php

declare(strict_types=1);

use Illuminate\Support\Str;

if (!function_exists('enum_with_translation')) {
    /**
     * @return array<mixed>
     */
    function enum_with_translation(string $enumName, string $translation): array
    {
        return array_map(
            function ($type) use ($translation) {
                return [
                    'key' => $type->name,
                    'name' =>
                        __(sprintf(
                            '%s.%s',
                            $translation,
                            Str::lower($type->name)
                        )),
                    'value' => $type->value
                ];
            },
            $enumName::cases()
        );
    }
}
