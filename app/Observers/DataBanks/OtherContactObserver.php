<?php

namespace App\Observers\DataBanks;

use App\Enums\DataBanks\DataBankTypeEnum;
use App\Models\DataBanks\OtherContact;

class OtherContactObserver
{
    public function creating(OtherContact $otherContact): void
    {
        $otherContact->type = DataBankTypeEnum::OTHER_CONTACT->value;
        $otherContact->number = (OtherContact::max('number') ?: 0) + 1;
    }
}
