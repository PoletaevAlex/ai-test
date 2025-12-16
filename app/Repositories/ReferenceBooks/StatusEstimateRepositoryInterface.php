<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusEstimateDto;
use App\Models\ReferenceBooks\StatusEstimate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface StatusEstimateRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function update(StatusEstimate $statusEstimate, StatusEstimateDto $dto): void;

    public function store(StatusEstimateDto $dto): void;
}
