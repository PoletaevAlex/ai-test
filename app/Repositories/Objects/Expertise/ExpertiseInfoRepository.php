<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\ExpertiseInfoDto;
use App\Models\Objects\Expertise\ExpertiseInfo;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ExpertiseInfoRepository implements ExpertiseInfoRepositoryInterface
{
    public function getByObjectId(ObjectModel $objectModel): ?ExpertiseInfo
    {
        return ExpertiseInfo::where('object_id', $objectModel->id)->first();
    }

    public function store(ObjectModel $objectModel): ExpertiseInfo
    {
        return ExpertiseInfo::create(['object_id' => $objectModel->id]);
    }

    public function update(ExpertiseInfo $expertiseInfo, ExpertiseInfoDto $dto): void
    {
        $expertiseInfo->update($dto->toArray());
    }
}
