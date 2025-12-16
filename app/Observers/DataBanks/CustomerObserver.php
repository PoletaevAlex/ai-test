<?php

namespace App\Observers\DataBanks;

use App\Enums\DataBanks\DataBankTypeEnum;
use App\Models\DataBanks\Customer;

class CustomerObserver
{
    public function creating(Customer $customer): void
    {
        $customer->type = DataBankTypeEnum::CUSTOMER->value;
        $customer->number = (Customer::max('number') ?: 0) + 1;
    }
}
