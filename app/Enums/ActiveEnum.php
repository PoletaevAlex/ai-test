<?php
declare(strict_types=1);

namespace App\Enums;

enum ActiveEnum: string
{
    case ACTIVE = 'active';

    CASE NOT_ACTIVE = 'not_active';
}
