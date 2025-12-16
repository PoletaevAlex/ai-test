<?php

namespace App\Observers\Objects;

use App\Enums\ReferenceBooks\StatusTzkEnum;
use App\Models\Objects\Design\DesignStatusTzk;
use App\Models\ReferenceBooks\StatusTzk;

class DesignStatusTzkObserver
{
    public function creating(DesignStatusTzk $designStatusTzk): void
    {
        if ($designStatusTzk->status_tzk_id === null) {
            $designStatusTzk->status_tzk_id = StatusTzk::where('system',StatusTzkEnum::CHECK->value)->first()->id;
        }
    }
}
