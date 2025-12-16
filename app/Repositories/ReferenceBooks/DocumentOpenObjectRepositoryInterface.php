<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\DocumentOpenObjectDto;
use App\Models\ReferenceBooks\DocumentOpenObject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface DocumentOpenObjectRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(DocumentOpenObjectDto $dto): void;

    public function update(DocumentOpenObject $documentOpenObject, DocumentOpenObjectDto $dto): void;
}
