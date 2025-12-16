<?php

namespace App\Observers\Objects;

use App\Models\Objects\Information\TepObject;

class TepObjectObserver
{
    public function creating(TepObject $tepObject): void
    {
        if ($tepObject->number === null) {
            $tepObject->number = (TepObject::where('object_id', $tepObject->object_id)->max('number') ?: 0) + 1;
        }
    }
}
