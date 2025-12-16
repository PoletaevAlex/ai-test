<?php

namespace App\Observers\Objects\Design;

use App\Enums\ReferenceBooks\StatusDesignEnum;
use App\Models\Objects\Design\DesignDocument;
use App\Models\ReferenceBooks\StatusDesign;
use App\Repositories\ReferenceBooks\StatusDesignRepositoryInterface;
use App\Services\Objects\Expertise\ExpertiseFileService;

class DesignDocumentObserver
{
    public function __construct(
        protected StatusDesignRepositoryInterface $statusDesignRepository,
        protected ExpertiseFileService $expertiseFileService
    )
    {}

    public function creating(DesignDocument $designDocument): void
    {
        if ($designDocument->status_design_id === null) {
            $designDocument->status_design_id = StatusDesign::where('system', StatusDesignEnum::CHECK->value)->first()->id;
        }
    }

    public function saving(DesignDocument $designDocument): void
    {
        if ($designDocument->isDirty('status_design_id')) {
            $status = $this->statusDesignRepository->findByStatus(StatusDesignEnum::AGREED->value);
            if (!$designDocument->draft && $status->id == $designDocument->status_design_id) {
                $this->expertiseFileService->cloneToExpertise($designDocument);
            }
        }
    }
}
