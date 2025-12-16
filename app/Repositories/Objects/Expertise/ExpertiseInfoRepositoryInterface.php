<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\ExpertiseInfoDto;
use App\Models\Objects\Expertise\ExpertiseInfo;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface ExpertiseInfoRepositoryInterface
{
    public function getByObjectId(ObjectModel $objectModel): ?ExpertiseInfo;

    public function store(ObjectModel $objectModel): ExpertiseInfo;

    public function update(ExpertiseInfo $expertiseInfo, ExpertiseInfoDto $dto): void;
}
