<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\DocumentOpenObjectDto;
use App\Models\ReferenceBooks\DocumentOpenObject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class DocumentOpenObjectRepository implements DocumentOpenObjectRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = DocumentOpenObject::select(['id', 'name'])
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
        return DocumentOpenObject::select('id', 'name', 'system');
    }

    public function store(DocumentOpenObjectDto $dto): void
    {
        DocumentOpenObject::create($dto->toArray());
    }

    public function update(DocumentOpenObject $documentOpenObject, DocumentOpenObjectDto $dto): void
    {
        $documentOpenObject->update($dto->toArray());
    }
}
