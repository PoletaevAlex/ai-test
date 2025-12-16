<?php

declare(strict_types=1);

if (!function_exists('num_to_word')) {
    /** @param array<mixed> $words */
    function num_to_word(int $num, array $words): string
    {
        $num = $num % 100;
        if ($num > 19) {
            $num = $num % 10;
        }
        switch ($num) {
            case 1:
                return ($words[0]);
            case 2:
            case 3:
            case 4:
                return ($words[1]);
            default:
                return ($words[2]);
        }
    }
}
