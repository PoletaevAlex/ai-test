<?php
declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\SubcontractorDto;
use App\Models\DataBanks\Subcontractor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface SubcontractorRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(SubcontractorDto $dto): Subcontractor;

    public function update(Subcontractor $subcontractor, SubcontractorDto $dto): void;
}
