<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\CauseStopDto;
use App\Models\ReferenceBooks\CauseStop;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface CauseStopRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(CauseStopDto $dto): void;

    public function update(CauseStop $causeStop, CauseStopDto $dto): void;
}
