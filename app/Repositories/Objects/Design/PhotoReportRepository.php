<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\PaginateDto;
use App\Models\Objects\Design\PhotoReport;
use App\Models\Objects\ObjectModel;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PhotoReportRepository implements PhotoReportRepositoryInterface
{
    public function getPhotos(ObjectModel $objectModel, PaginateDto $dto): LengthAwarePaginator
    {
        return PhotoReport::select('id', 'photo', 'preview', 'created_at')
            ->where('object_id', $objectModel->id)
            ->latest()
            ->paginate(
                perPage: $dto->perPage,
                page: $dto->page
            );
        ;
    }
}
