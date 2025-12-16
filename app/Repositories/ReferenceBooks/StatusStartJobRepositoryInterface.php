<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusStartJobDto;
use App\Models\ReferenceBooks\StatusStartJob;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface StatusStartJobRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(StatusStartJobDto $dto): void;

    public function update(StatusStartJob $statusStartJob, StatusStartJobDto $dto): void;
}
