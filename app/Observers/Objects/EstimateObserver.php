<?php

namespace App\Observers\Objects;

use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Models\Objects\Design\Estimate;

class EstimateObserver
{
    public function creating(Estimate $estimate): void
    {
        if ($estimate->status === null) {
            $estimate->status = DefaultStatusEnum::CHECK->value;
        }
    }
}
