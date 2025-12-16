<?php

namespace App\Observers\Objects;

use App\Models\Objects\Design\AccessLetter;

class AccessLetterObserver
{
    public function creating(AccessLetter $accessLetter): void
    {
        if ($accessLetter->number === null) {
            $accessLetter->number = (AccessLetter::where('object_id', $accessLetter->object_id)->max('number') ?: 0) + 1;
        }
    }
}
