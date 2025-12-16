<?php

declare(strict_types=1);

namespace App\Enums\Objects\Design;

enum DefaultStatusColorEnum: string
{
    case CHECK = 'white';
    case AGREED = 'green';
    case CANCELLED = 'red';
    case NEED_CORRECTION = 'yellow';
}
