<?php

namespace App\Observers\DataBanks;

use App\Enums\DataBanks\DataBankTypeEnum;
use App\Models\DataBanks\LocalBody;

class LocalBodyObserver
{
    public function creating(LocalBody $localBody): void
    {
        $localBody->type = DataBankTypeEnum::LOCAL_BODIES->value;
        $localBody->number = (LocalBody::max('number') ?: 0) + 1;
    }
}
