<?php

namespace App\Observers\Objects;

use App\Models\Objects\Information\DocumentOpen;

class DocumentOpenObserver
{
    public function creating(DocumentOpen $documentOpen): void
    {
        if ($documentOpen->number === null) {
            $documentOpen->number = (DocumentOpen::where('object_id', $documentOpen->object_id)->max('number') ?: 0) + 1;
        }
    }
}
