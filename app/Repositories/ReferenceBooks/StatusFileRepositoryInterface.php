<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusFileDto;
use App\Models\ReferenceBooks\StatusFile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface StatusFileRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function update(StatusFile $statusFile, StatusFileDto $dto): void;

    public function store(StatusFileDto $dto): void;

    public function findByStatus(string $status): StatusFile;
}
