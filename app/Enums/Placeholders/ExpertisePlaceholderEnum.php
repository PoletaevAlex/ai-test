<?php

declare(strict_types=1);

namespace App\Enums\Placeholders;

enum ExpertisePlaceholderEnum: string
{
    case EXPERTISE_AGREEMENT = 'expertise_agreement';
    case EXPERTISE_DATE = 'expertise_date';
    case EXPERTISE_NUMBER = 'expertise_number';
    case EXPERTISE_ADDRESS = 'expertise_address';
    case EXPERTISE_INVOICE = 'expertise_invoice';
    case EXPERTISE_COST = 'expertise_cost';
    case EXPERTISE_PERIOD = 'expertise_period';
    case EXPERTISE_PERIOD_ADDITIONAL = 'expertise_period_additional';
    case EXPERTISE_EXPERT = 'expertise_expert';
}
