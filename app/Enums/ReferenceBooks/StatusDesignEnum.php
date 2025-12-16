<?php

declare(strict_types=1);

namespace App\Enums\ReferenceBooks;

enum StatusDesignEnum: string
{
    case CHECK = 'check';
    case NEED_CORRECTION = 'need_correction';
    case AGREED = 'agreed';
    case CANCELLED = 'cancelled';
}
