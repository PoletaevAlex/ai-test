<?php
declare(strict_types=1);

namespace App\Services\Objects\Design;

use App\Dto\Files\FileInfoDto;
use App\Dto\Objects\Design\DesignDocumentDto;
use App\Dto\Objects\Design\DesignDocumentTableDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Facades\CipherLogicFacade;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Design\DesignDocument;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Design\DesignDocumentRepositoryInterface;
use App\Traits\UpdateTableInterface;
use App\Traits\UpdateTableTrait;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class DesignDocumentService implements UpdateTableInterface
{
    use UpdateTableTrait;

    public function __construct(
        protected DesignDocumentRepositoryInterface $repository
    ) {
    }

    public function store(DesignDocumentDto $dto): void
    {
        $element = $this->repository->store($dto);
        $this->saveFile($element, SaveFileDto::from(['file' => $dto->file]));
        if ($dto->fileRemark) {
            $this->saveRemark($element, SaveFileDto::from(['file' => $dto->fileRemark]));
        }
        CipherLogicFacade::saveParent($element);
        $this->repository->updateFolder($element);
    }

    private function saveFile(DesignDocument $designDocument, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = $this->writeFile($designDocument, $dto);
            $designDocument->file_path = $file->path;
            $designDocument->file_name = CipherLogicFacade::getName($file->name);
            $designDocument->save();
        }
    }

    private function saveRemark(DesignDocument $designDocument, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = $this->writeFile($designDocument, $dto, 'remark');
            $designDocument->file_remark_path = $file->path;
            $designDocument->file_remark_name = $file->name;
            $designDocument->save();
        }
    }

    private function writeFile(DesignDocument $designDocument, SaveFileDto $dto, string $column = 'file'): FileInfoDto
    {
        return FileSystemFacade::storeFileInfo($dto->file, 'design_document', "$column/$designDocument->id");
    }

    public function update(DesignDocument $designDocument, DesignDocumentDto $dto): void
    {
        $this->repository->update($designDocument, $dto);
        if ($dto->file) {
            $filePath = $designDocument->getRawOriginal('file_path');
            if ($filePath) {
                $this->deleteFile($designDocument, $filePath);
            }
            $this->saveFile($designDocument, SaveFileDto::from(['file' => $dto->file]));
        }
        if ($dto->fileRemark) {
            $fileRemarkPath = $designDocument->getRawOriginal('file_remark_path');
            if ($fileRemarkPath) {
                $this->deleteFile($designDocument, $fileRemarkPath);
            }
            $this->saveRemark($designDocument, SaveFileDto::from(['file' => $dto->fileRemark]));
        }
        $this->repository->updateFolder($designDocument);
    }

    private function deleteFile(DesignDocument $designDocument, ?string $filePath): void
    {
        if ($filePath) {
            $isUsed = $this->repository->isFileUsed($designDocument, $filePath);
            if (!$isUsed) {
                $disk = FileSystemFacade::getDisk($filePath);
                FileSystemFacade::deleteFile($disk);
            }
        }
    }

    public function destroy(DesignDocument $designDocument)
    {
        $siblings = $this->repository->getElementByCipher($designDocument);
        if ($designDocument->parent_id === null && $siblings->isNotEmpty()) {
            $newParent = $siblings->sortByDesc('version')->first();
            $newParent->parent_id = null;
            $newParent->save();
            $this->repository->updateParent($newParent);
        }

        $filePath = $designDocument->getRawOriginal('file_path');
        $fileRemarkPath = $designDocument->getRawOriginal('file_remark_path');
        $this->deleteFile($designDocument, $filePath);
        $this->deleteFile($designDocument, $fileRemarkPath);
        $designDocument->delete();
    }

    public function datatable(DesignDocumentTableDto $dto, ObjectModel $objectModel, string $draft): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($dto, $objectModel, $draft === 'draft'))
            ->setTransformer(function (DesignDocument $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                $this->applyFilters($query, $dto);
            });
    }

    private function applyFilters(Builder $query, DesignDocumentTableDto $dto): void
    {
        if ($dto->search !== null) {
            $search = prepare_keyword($dto->search);
            $query->where(function (Builder $query) use ($search, $dto) {
                $query->whereRaw("cipher like ?", [$search])
                    ->orWhere('version', '=', $dto->search);
            });
        }
        if ($dto->statusDesignId) {
            $query->where('status_design_id', '=', $dto->statusDesignId);
        }

        if ($dto->statusCompleted) {
            $query->where('status_completed', '=', $dto->statusCompleted);
        }

        if ($dto->periodDto->start) {
            $query->where('created_at', '>=', $dto->periodDto->start);
        }

        if ($dto->periodDto->end) {
            $query->where('created_at', '<=', $dto->periodDto->end);
        }
    }

    public function move(DesignDocument $designDocument): void
    {
        CipherLogicFacade::move($designDocument);
    }
}
