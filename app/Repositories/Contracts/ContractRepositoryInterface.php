<?php
declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Dto\BaseSearchDto;
use App\Dto\Contracts\ContractDto;
use App\Models\Contracts\Contract;
use App\Models\Contracts\Subcontractor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContractRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function getById(int $id): Contract|Subcontractor;

    public function store(ContractDto $dto): Contract|Subcontractor;

    public function update(int $id, ContractDto $dto): void;
}
