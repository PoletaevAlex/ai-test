<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\PaginateDto;
use App\Models\Objects\ObjectModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PhotoReportRepositoryInterface
{
    public function getPhotos(ObjectModel $objectModel, PaginateDto $dto): LengthAwarePaginator;
}
