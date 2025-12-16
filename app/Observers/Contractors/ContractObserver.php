<?php

namespace App\Observers\Contractors;

use App\Enums\Contracts\ContractTypeEnum;
use App\Models\Contracts\Contract;

class ContractObserver
{
    public function creating(Contract $customer): void
    {
        $customer->type = ContractTypeEnum::CONTRACT->value;
        $customer->system_number = (Contract::max('system_number') ?: 0) + 1;
    }
}
