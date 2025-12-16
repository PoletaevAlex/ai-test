<?php

declare(strict_types=1);

use Illuminate\Support\Str;

if (!function_exists('prepare_keyword')) {
    /**
     * @return string
     */
    function prepare_keyword(string $keyword, bool $onlyLiteralAndDigit = false): string
    {
        $keyword = trim($keyword);
        $keyword = Str::lower($keyword);
        if ($onlyLiteralAndDigit) {
            $keyword = preg_replace('/[^a-zА-Яа-я0-9]+/ui', '', $keyword);
        } else {
            $keyword = preg_replace('/\s+/', ' ', $keyword);
        }
        return '%' . $keyword . '%';
    }
}
