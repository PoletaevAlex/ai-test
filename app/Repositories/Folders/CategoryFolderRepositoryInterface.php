<?php
declare(strict_types=1);

namespace App\Repositories\Folders;

use App\Dto\BaseSearchDto;
use App\Dto\Folders\CategoryFolderCloneDto;
use App\Dto\Folders\CategoryFolderDto;
use App\Dto\Folders\CategoryFolderListDto;
use App\Models\Folders\CategoryFolder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection as SupportCollection;

interface CategoryFolderRepositoryInterface
{
    public function list(CategoryFolderListDto $dto): Collection;

    public function getSystemFolder(CategoryFolderListDto $dto): Collection;

    public function insertArray(array $data): void;

    public function upsertCollection(array $data): void;

    public function store(CategoryFolderDto|CategoryFolderCloneDto $dto): CategoryFolder;

    public function update(CategoryFolder $categoryFolder, CategoryFolderDto $dto): void;

    public function getById(int $id): ?CategoryFolder;

    public function getFoldersRecursivelyBySystemName(CategoryFolderListDto $dto, string $systemName): SupportCollection;

    public function getBySystem(string $system, string $type): ?CategoryFolder;
}
