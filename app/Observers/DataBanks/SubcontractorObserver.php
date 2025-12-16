<?php

namespace App\Observers\DataBanks;

use App\Enums\DataBanks\DataBankTypeEnum;
use App\Models\DataBanks\Subcontractor;

class SubcontractorObserver
{
    public function creating(Subcontractor $subcontractor): void
    {
        $subcontractor->type = DataBankTypeEnum::SUBCONTRACTOR->value;
        $subcontractor->number = (Subcontractor::max('number') ?: 0) + 1;
    }
}
