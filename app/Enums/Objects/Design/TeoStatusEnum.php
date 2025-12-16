<?php

declare(strict_types=1);

namespace App\Enums\Objects\Design;

enum TeoStatusEnum: string
{
    case LOADED = 'loaded';
    case WARNED = 'warned';
    case AGREED = 'agreed';
}
