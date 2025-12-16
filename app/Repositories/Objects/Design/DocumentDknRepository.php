<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\DocumentDknDto;
use App\Enums\Objects\Design\DefaultStatusEnum;
use App\Models\Objects\Design\CipherModel;
use App\Models\Objects\Design\DocumentDkn;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DocumentDknRepository implements DocumentDknRepositoryInterface, CipherLogicInterface, IsFileUsedRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel, bool $draft): Builder
    {
        return DocumentDkn::select('*')
            ->addSelect(DB::raw('COALESCE(parent_id, id) as group'))
            ->where('draft', $draft)
            ->where('object_id', $objectModel->id);
    }

    public function store(DocumentDknDto $dto, ObjectModel $objectModel): DocumentDkn
    {
        return DocumentDkn::create(array_merge($dto->toArray(), ['object_id' => $objectModel->id]));
    }

    public function update(DocumentDkn $documentDkn, DocumentDknDto $dto): void
    {
        $documentDkn->update($dto->toArray());
    }

    private function builderParent(CipherModel $documentDkn)
    {
        $documentDkn = $documentDkn->fresh();
        return DocumentDkn::where('object_id', $documentDkn->object_id)
            ->where('id', '<>', $documentDkn->id)
            ->where('cipher', 'like', sprintf("%%%s%%", $documentDkn->short_cipher))
            ->where('part', $documentDkn->part)
            ->where('draft', $documentDkn->draft);
    }

    public function getElementByCipher(CipherModel $documentDkn): Collection
    {
        return $this->builderParent($documentDkn)->get();
    }

    public function updateParent(CipherModel $documentDkn): void
    {
        $this->builderParent($documentDkn)
            ->update([
                'parent_id' => $documentDkn->id
            ]);
    }

    public function isFileUsed(CipherModel $documentDkn, string $path): bool
    {
        return DocumentDkn::where('object_id', $documentDkn->object_id)
            ->where('cipher', 'like', sprintf("%%%s%%", $documentDkn->short_cipher))
            ->where('part', $documentDkn->part)
            ->where('id', '<>', $documentDkn->id)
            ->where(function ($query) use ($path) {
                $query->where('file_path', $path)
                    ->orWhere('file_remark_path', $path);
            })
            ->exists();
    }
}
