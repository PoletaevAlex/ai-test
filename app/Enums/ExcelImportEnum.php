<?php

declare(strict_types=1);

namespace App\Enums;

enum ExcelImportEnum: string
{
    case TEP_REFERENCE_BOOK = 'tep_reference_book';
    case CUSTOMER = 'customer';
    case LOCAL_BODIES = 'local-bodies';
    case SUBCONTRACTOR = 'subcontractors';
    case OTHER_CONTACT = 'other-contacts';
    case AUCTION_GANTT = 'auction_gantt';
    case COST_CARD = 'cost_card';
}
