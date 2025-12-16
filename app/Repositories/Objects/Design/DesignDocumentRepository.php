<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\Objects\Design\DesignDocumentDto;
use App\Dto\Objects\Design\DesignDocumentTableDto;
use App\Enums\Objects\Design\FolderDesignEnum;
use App\Enums\ReferenceBooks\StatusDesignEnum;
use App\Enums\ReferenceBooks\StatusFileEnum;
use App\Models\Objects\Design\CipherModel;
use App\Models\Objects\Design\DesignDocument;
use App\Models\Objects\ObjectModel;
use App\Repositories\Folders\CategoryFolderRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusDesignRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DesignDocumentRepository implements DesignDocumentRepositoryInterface, CipherLogicInterface, IsFileUsedRepositoryInterface
{
    public function __construct(
        protected StatusDesignRepositoryInterface $statusDesignRepository,
        protected CategoryFolderRepositoryInterface $categoryFolderRepository
    )
    {}

    public function datatableBuilder(DesignDocumentTableDto $dto, ObjectModel $objectModel, bool $draft): Builder
    {
        $categoryFolder = $this->categoryFolderRepository->getById($dto->categoryFolderId);
        $statusDesign = $this->statusDesignRepository->findByStatus(StatusDesignEnum::NEED_CORRECTION->value);
        $query = DesignDocument::select('*')
            ->addSelect(DB::raw('COALESCE(parent_id, id) as group'))
            ->where('draft', $draft)
            ->where('object_id', $objectModel->id);
        if ($categoryFolder->system === FolderDesignEnum::UNASSIGNED->value) {
            return $query->where(function ($item) use ($categoryFolder) {
                $item->whereNull('category_folder_id')
                    ->orWhere('category_folder_id', $categoryFolder->id);
            });
        }
        if ($categoryFolder->system === FolderDesignEnum::REQUIRES_CORRECTION->value) {
            return $query->where(function ($item) use ($categoryFolder, $statusDesign) {
                $item
                    ->where('status_design_id', $statusDesign->id)
                    ->orWhere('category_folder_id', $categoryFolder->id);
            });
        }
        if ($categoryFolder->system != FolderDesignEnum::ALL_FILES->value) {
            $query->where('category_folder_id', $dto->categoryFolderId);
        }
        return $query;
    }

    public function store(DesignDocumentDto $dto): DesignDocument
    {
        return DesignDocument::create($dto->toArray());
    }

    public function update(DesignDocument $designDocument, DesignDocumentDto $dto): void
    {
        $designDocument->update($dto->toArray());
    }

    private function builderParent(CipherModel $designDocument)
    {
        $designDocument = $designDocument->fresh();
        return DesignDocument::where('object_id', $designDocument->object_id)
            ->where('id', '<>', $designDocument->id)
            ->where('cipher', 'like', sprintf("%%%s%%", $designDocument->short_cipher))
            ->where('part', $designDocument->part)
            ->where('draft', $designDocument->draft);
    }

    public function getElementByCipher(CipherModel $designDocument): Collection
    {
        return $this->builderParent($designDocument)->get();
    }

    public function updateParent(CipherModel $designDocument): void
    {
        $this->builderParent($designDocument)
            ->update([
                'parent_id' => $designDocument->id
            ]);
    }

    public function isFileUsed(CipherModel $designDocument, string $path): bool
    {
        return DesignDocument::where('object_id', $designDocument->object_id)
            ->where('id', '<>', $designDocument->id)
            ->where(function ($query) use ($path) {
                $query->where('file_path', $path)
                    ->orWhere('file_remark_path', $path);
            })
            ->exists();
    }

    public function findByObject(ObjectModel $objectModel): Collection
    {
        return DesignDocument::where('object_id', $objectModel->id)->get();
    }

    public function updateFolder(CipherModel $designDocument): void
    {
        $this->builderParent($designDocument)
            ->update([
                'category_folder_id' => $designDocument->category_folder_id
            ]);
    }
}
