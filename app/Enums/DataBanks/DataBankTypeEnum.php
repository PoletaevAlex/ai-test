<?php

declare(strict_types=1);

namespace App\Enums\DataBanks;

enum DataBankTypeEnum: string
{
    case CUSTOMER = 'customers';
    case LOCAL_BODIES = 'local-bodies';
    case SUBCONTRACTOR = 'subcontractors';
    case OTHER_CONTACT = 'other-contacts';
}
