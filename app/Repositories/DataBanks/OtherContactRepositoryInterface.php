<?php
declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\OtherContactDto;
use App\Models\DataBanks\OtherContact;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface OtherContactRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(OtherContactDto $dto): OtherContact;

    public function update(OtherContact $otherContact, OtherContactDto $dto): void;
}
