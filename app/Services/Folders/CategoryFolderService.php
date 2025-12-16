<?php
declare(strict_types=1);

namespace App\Services\Folders;

use App\Dto\Folders\CategoryFolderCloneDto;
use App\Dto\Folders\CategoryFolderDto;
use App\Dto\Folders\CategoryFolderListDto;
use App\Dto\Folders\CategoryMoveDto;
use App\Models\Folders\CategoryFolder;
use App\Models\Objects\ObjectModel;
use App\Repositories\Folders\CategoryFolderRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class CategoryFolderService
{
    public function __construct(
        protected CategoryFolderRepositoryInterface $repository
    )
    {}

    public function store(CategoryFolderDto $dto)
    {
        return $this->repository->store($dto);
    }

    public function update(CategoryFolder $categoryFolder, CategoryFolderDto $dto)
    {
        $this->repository->update($categoryFolder, $dto);
    }

    public function destroy(CategoryFolder $categoryFolder)
    {
        $categoryFolder->delete();
    }

    public function list(CategoryFolderListDto $dto)
    {
        $elements = $this->repository->list($dto);
        if ($elements->whereNotNull('system')->count() === 0) {
            $elements = $this->cloneElement($dto);
        }
        return $this->conversion($elements);
    }

    private function cloneElement(CategoryFolderListDto $dto): Collection
    {
        $cloneElement = $this->repository->getSystemFolder($dto);
        $idMap = [];
        foreach ($cloneElement as $element) {
            $newObject = $this->repository->store(
                CategoryFolderCloneDto::from([
                    'name' => $element->name,
                    'type' => $element->type,
                    'object_id' => $dto->objectModel->id,
                    'parent_id' =>  $element->parent_id !== null && $idMap[$element->parent_id] ? $idMap[$element->parent_id] : $element->parent_id,
                    'system' => $element->system,
                    'sort' => $element->sort
                ])
            );
            $idMap[$element->id] = $newObject->id;
        }
        return  $this->repository->list($dto);
    }

    private function conversion(Collection $data): array
    {
        $data = $data->sortBy('sort');
        $items = [];
        foreach ($data as $item) {
            $itemArray = $item->toArray();
            $itemArray['children'] = [];
            $items[$item['id']] = $itemArray;
        }
        $tree = [];
        foreach ($items as $id => &$node) {
            if ($node['parent_id'] === null) {
                $tree[$id] = &$node;
            } else {
                if (isset($items[$node['parent_id']])) {
                    $items[$node['parent_id']]['children'][] = &$node;
                }
            }
    }
        return array_values($tree);
    }

    public function move(CategoryMoveDto $dto): void
    {
        $items = $this->transformArrayToInsert($dto);
        $this->repository->upsertCollection($items->toArray());
    }

    private function transformArrayToInsert(CategoryMoveDto $dto): Collection
    {
        return collect($dto->data)->map(function ($item, $key) {
            unset($item['children']);
            $item['sort'] = $key + 1;
            return $item;
        });
    }
}
