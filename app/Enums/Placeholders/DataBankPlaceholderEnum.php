<?php

declare(strict_types=1);

namespace App\Enums\Placeholders;

enum DataBankPlaceholderEnum: string
{
    case CUSTOMER = 'customers';
    case LOCAL_BODIES = 'local_bodies';
    case SUBCONTRACTOR = 'subcontractors';
    case OTHER_CONTACT = 'other_contacts';
}
