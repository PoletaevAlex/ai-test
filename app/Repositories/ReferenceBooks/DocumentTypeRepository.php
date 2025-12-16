<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\DocumentTypeDto;
use App\Models\ReferenceBooks\DocumentType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class DocumentTypeRepository implements DocumentTypeRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = DocumentType::select(['id', 'name'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('name', 'ilike', prepare_keyword($request->q ?? ''));
            })
            ->when(request()->order === null, function ($query) {
                $query->orderByDesc('id');
            });
        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                /**
                 * @var string $key
                 */
                if (is_array($value)) {
                    $query = $query->whereIn($key, $value);
                } else {
                    $query = $query->where($key, $value);
                }
            }
        }
        return $query->orderBy('name')
            ->paginate(15);
    }

    public function datatableBuilder(): Builder
    {
        return DocumentType::select(['id', 'name']);
    }

    public function store(DocumentTypeDto $dto): void
    {
        DocumentType::create($dto->toArray());
    }

    public function update(DocumentType $documentType, DocumentTypeDto $dto): void
    {
        $documentType->update($dto->toArray());
    }

    public function getNotDeleted(): Builder
    {
        return DocumentType::select('id', 'name');
    }
}
