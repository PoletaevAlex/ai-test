<?php
declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\LocalBodyDto;
use App\Models\DataBanks\LocalBody;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface LocalBodyRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(LocalBodyDto $dto): LocalBody;

    public function update(LocalBody $localBody, LocalBodyDto $dto): void;
}
