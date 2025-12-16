<?php

namespace App\Observers\Objects;

use App\Models\Objects\Design\Teo;

class TeoObserver
{
    public function creating(Teo $teo): void
    {
        if ($teo->number === null) {
            $teo->number = (Teo::where('object_id', $teo->object_id)->max('number') ?: 0) + 1;
        }
    }
}
