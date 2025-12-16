<?php
declare(strict_types=1);

namespace App\Repositories\DocumentTemplates;

use App\Dto\BaseSearchDto;
use App\Models\DocumentTemplates\DocumentTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface DocumentTemplateRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function find(int $id): ?DocumentTemplate;
}
