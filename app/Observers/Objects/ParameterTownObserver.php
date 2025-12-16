<?php

namespace App\Observers\Objects;

use App\Models\Objects\Information\ParameterTown;

class ParameterTownObserver
{
    public function creating(ParameterTown $parameterTown): void
    {
        if ($parameterTown->number === null) {
            $parameterTown->number = (ParameterTown::where('object_id', $parameterTown->object_id)->max('number') ?: 0) + 1;
        }
    }
}
