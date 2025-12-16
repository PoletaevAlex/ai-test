<?php

declare(strict_types=1);

namespace App\Enums\Objects\Design;

enum DefaultStatusEnum: string
{
    case CHECK = 'check';
    case AGREED = 'agreed';
    case CANCELLED = 'cancelled';
    case NEED_CORRECTION = 'need_correction';
}
