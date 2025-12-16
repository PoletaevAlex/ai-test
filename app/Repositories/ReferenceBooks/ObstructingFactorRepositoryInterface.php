<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\ObstructingFactorDto;
use App\Models\ReferenceBooks\ObstructingFactor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface ObstructingFactorRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(ObstructingFactorDto $dto): void;

    public function update(ObstructingFactor $obstructingFactor, ObstructingFactorDto $dto): void;
}
