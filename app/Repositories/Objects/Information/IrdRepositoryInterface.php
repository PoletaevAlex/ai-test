<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\IrdDto;
use App\Models\Objects\Information\Ird;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface IrdRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function store(IrdDto $dto): Ird;

    public function update(Ird $ird, IrdDto $dto): void;
}
