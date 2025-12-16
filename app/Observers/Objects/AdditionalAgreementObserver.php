<?php

namespace App\Observers\Objects;

use App\Models\Objects\Expertise\AdditionalAgreement;

class AdditionalAgreementObserver
{
    public function creating(AdditionalAgreement $additionalAgreement): void
    {
        if ($additionalAgreement->number === null) {
            $additionalAgreement->number = (AdditionalAgreement::where('object_id', $additionalAgreement->object_id)->max('number') ?: 0) + 1;
        }
    }
}
