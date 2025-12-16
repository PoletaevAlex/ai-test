<?php

namespace App\Observers\Objects;

use App\Models\Objects\Information\Ird;

class IrdObserver
{
    public function creating(Ird $ird): void
    {
        if ($ird->number === null) {
            $ird->number = (Ird::where('object_id', $ird->object_id)->max('number') ?: 0) + 1;
        }
    }
}
