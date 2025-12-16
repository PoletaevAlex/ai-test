<?php

namespace App\Observers\Objects\Expertise;

use App\Models\Objects\Expertise\ExpertiseFile;

class ExpertiseFileObserver
{
    public function creating(ExpertiseFile $expertiseFile): void
    {
        if ($expertiseFile->user_id === null) {
            $expertiseFile->user_id = auth()->user()->id;
        }
    }
}
