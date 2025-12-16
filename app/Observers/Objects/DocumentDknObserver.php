<?php

namespace App\Observers\Objects;

use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Models\Objects\Design\DocumentDkn;

class DocumentDknObserver
{
    public function creating(DocumentDkn $documentDkn): void
    {
        if ($documentDkn->status === null) {
            $documentDkn->status = DefaultStatusEnum::CHECK->value;
        }
    }
}
