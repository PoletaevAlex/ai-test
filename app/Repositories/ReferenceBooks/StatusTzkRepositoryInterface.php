<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusTzkDto;
use App\Models\ReferenceBooks\StatusTzk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface StatusTzkRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(StatusTzkDto $dto): void;

    public function update(StatusTzk $statusTzk, StatusTzkDto $dto): void;
    public function findByStatus(string $status): ?StatusTzk;
}
