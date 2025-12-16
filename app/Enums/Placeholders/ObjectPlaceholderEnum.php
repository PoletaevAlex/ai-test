<?php

declare(strict_types=1);

namespace App\Enums\Placeholders;

enum ObjectPlaceholderEnum: string
{
    case OBJECT_SUBJECT = 'subject';
    case OBJECT_COUNTY = 'county';
    case OBJECT_DISTRICT = 'district';
    case OBJECT_ADDRESS = 'address';
    case OBJECT_CONTRACT = 'contract';
    case OBJECT_DATE = 'date';
    case OBJECT_CUSTOMER_NAME = 'customer';
    case OBJECT_START_JOB = 'start_job';
    case OBJECT_END_JOB = 'end_job';
    case OBJECT_AMOUNT = 'amount';
}
