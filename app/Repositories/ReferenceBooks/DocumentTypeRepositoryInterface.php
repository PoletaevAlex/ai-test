<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\DocumentTypeDto;
use App\Models\ReferenceBooks\DocumentType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface DocumentTypeRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(DocumentTypeDto $dto): void;

    public function update(DocumentType $documentType, DocumentTypeDto $dto): void;

    public function getNotDeleted(): Builder;
}
