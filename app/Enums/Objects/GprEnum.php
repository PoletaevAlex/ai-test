<?php

declare(strict_types=1);

namespace App\Enums\Objects;

enum GprEnum: string
{
    case CONTRACT = 'contract';
    case DESIGN = 'design';
    case SMR = 'smr';
}
