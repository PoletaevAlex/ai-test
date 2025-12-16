<?php
declare(strict_types=1);

namespace App\Repositories\Folders;

use App\Dto\BaseSearchDto;
use App\Dto\Folders\CategoryFolderCloneDto;
use App\Dto\Folders\CategoryFolderDto;
use App\Dto\Folders\CategoryFolderListDto;
use App\Models\Folders\CategoryFolder;
use App\Models\Folders\SystemCategoryFolder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;

class CategoryFolderRepository implements CategoryFolderRepositoryInterface
{
    public function list(CategoryFolderListDto $dto): Collection
    {
        return CategoryFolder::select(['id', 'name', 'sort', 'parent_id', 'type', 'system'])
            ->where('type', $dto->type)
            ->when($dto->objectModel !== null, function ($query) use ($dto) {
                $query->where(function ($item) use ($dto) {
                    $item->whereNull('object_id')
                        ->orWhere('object_id', $dto->objectModel->id);
                });
            })
            ->get();
    }

    public function getFoldersRecursivelyBySystemName(CategoryFolderListDto $dto, string $systemName): SupportCollection
    {
        $allFolders = $this->list($dto);

        $rootFolder = $allFolders->first(function ($folder) use ($systemName) {
            return $folder->system === $systemName;
        });

        if (!$rootFolder) {
            return new SupportCollection();
        }

        return $this->collectFoldersRecursive($rootFolder, $allFolders);
    }

    private function collectFoldersRecursive(CategoryFolder $parent, Collection $allFolders): SupportCollection
    {
        $items = new SupportCollection([$parent]);

        $children = $allFolders->where('parent_id', $parent->id);

        foreach ($children as $child) {
            $items = $items->merge($this->collectFoldersRecursive($child, $allFolders));
        }

        return $items;
    }

    public function getSystemFolder(CategoryFolderListDto $dto): Collection
    {
        return SystemCategoryFolder::select(['id', 'name', 'sort', 'parent_id', 'type', 'system'])
            ->where('type', $dto->type)->get();
    }

    public function insertArray(array $data): void
    {
        DB::table('category_folders')->insert($data);
    }

    public function upsertCollection(array $data): void
    {
        DB::table('category_folders')->upsert(
            $data,
            ['id'],
            ['sort', 'parent_id']
        );
    }

    public function store(CategoryFolderDto|CategoryFolderCloneDto $dto): CategoryFolder
    {
        return CategoryFolder::create($dto->toArray());
    }

    public function update(CategoryFolder $categoryFolder, CategoryFolderDto $dto): void
    {
        $categoryFolder->update($dto->toArray());
    }

    public function getById(int $id): ?CategoryFolder
    {
        return CategoryFolder::where('id', $id)->first();
    }

    public function getBySystem(string $system, string $type): ?CategoryFolder
    {
        return CategoryFolder::where('system', $system)->where('type', $type)->first();
    }
}
