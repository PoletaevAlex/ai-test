<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\Objects\Design\DesignStatusTzkDto;
use App\Enums\ReferenceBooks\StatusTzkEnum;
use App\Models\Objects\Design\CipherModel;
use App\Models\Objects\Design\DesignStatusTzk;
use App\Models\Objects\ObjectModel;
use App\Repositories\ReferenceBooks\StatusTzkRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DesignStatusTzkRepository implements DesignStatusTzkRepositoryInterface, CipherLogicInterface, IsFileUsedRepositoryInterface
{
    public function __construct(
        protected StatusTzkRepositoryInterface $statusTzkRepository
    ) {
    }

    public function datatableBuilder(ObjectModel $objectModel, bool $draft): Builder
    {
        return DesignStatusTzk::select('*')
            ->addSelect(DB::raw('COALESCE(parent_id, id) as group'))
            ->where('draft', $draft)
            ->where('object_id', $objectModel->id);
    }

    public function store(DesignStatusTzkDto $dto, ObjectModel $objectModel): DesignStatusTzk
    {
        return DesignStatusTzk::create(array_merge($dto->toArray(), ['object_id' => $objectModel->id]));
    }

    public function update(DesignStatusTzk $designStatusTzk, DesignStatusTzkDto $dto): void
    {
        $designStatusTzk->update($dto->toArray());
    }

    private function builderParent(CipherModel $designStatusTzk)
    {
        $designStatusTzk = $designStatusTzk->fresh();
        return DesignStatusTzk::where('object_id', $designStatusTzk->object_id)
            ->where('id', '<>', $designStatusTzk->id)
            ->where('cipher', 'like', sprintf("%%%s%%", $designStatusTzk->short_cipher))
            ->where('part', $designStatusTzk->part)
            ->where('draft', $designStatusTzk->draft);
    }

    public function getElementByCipher(CipherModel $designStatusTzk): Collection
    {
        return $this->builderParent($designStatusTzk)->get();
    }

    public function updateParent(CipherModel $designStatusTzk): void
    {
        $this->builderParent($designStatusTzk)
            ->update([
                    'parent_id' => $designStatusTzk->id
                ]);
    }

    public function isFileUsed(CipherModel $designStatusTzk, string $path): bool
    {
        return DesignStatusTzk::where('object_id', $designStatusTzk->object_id)
            ->where('id', '<>', $designStatusTzk->id)
            ->where(function ($query) use ($path) {
                $query->where('file_path', $path)
                    ->orWhere('file_remark_path', $path);
            })
            ->exists();
    }

    public function findByObject(ObjectModel $objectModel): Collection
    {
        return DesignStatusTzk::where('object_id', $objectModel->id)->get();
    }
}
