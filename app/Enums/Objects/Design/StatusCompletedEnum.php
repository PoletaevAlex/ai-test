<?php

declare(strict_types=1);

namespace App\Enums\Objects\Design;

enum StatusCompletedEnum: string
{
    case NOT_CORRECTED = 'not_corrected';
    case CORRECTED = 'corrected';
    case SEND_CUSTOMER = 'send_customer';
}
