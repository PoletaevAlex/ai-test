<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\LinkPortalDto;
use App\Models\ReferenceBooks\LinkPortal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface LinkPortalRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(LinkPortalDto $dto): void;

    public function update(LinkPortal $linkPortal, LinkPortalDto $dto): void;
}
