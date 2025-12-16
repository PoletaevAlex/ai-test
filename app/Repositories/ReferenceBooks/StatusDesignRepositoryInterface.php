<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusDesignDto;
use App\Models\ReferenceBooks\StatusDesign;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface StatusDesignRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function update(StatusDesign $statusDesign, StatusDesignDto $dto): void;

    public function store(StatusDesignDto $dto): void;

    public function findByStatus(string $status): ?StatusDesign;
}
