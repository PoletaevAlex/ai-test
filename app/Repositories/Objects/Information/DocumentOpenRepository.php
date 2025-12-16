<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\DocumentOpenDto;
use App\Models\Objects\Information\DocumentOpen;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class DocumentOpenRepository implements DocumentOpenRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        return DocumentOpen::select('id', 'name', 'number', 'file', 'file_name', 'document_template_id')
            ->where('object_id', $objectModel->id);
    }

    public function store(DocumentOpenDto $dto): DocumentOpen
    {
        return DocumentOpen::create($dto->toArray());
    }

    public function update(DocumentOpen $documentOpen, DocumentOpenDto $dto): void
    {
        $documentOpen->update($dto->toArray());
    }
}
