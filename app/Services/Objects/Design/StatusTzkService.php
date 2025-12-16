<?php
declare(strict_types=1);

namespace App\Services\Objects\Design;

use App\Dto\Files\FileInfoDto;
use App\Dto\Objects\Design\DesignStatusTzkDto;
use App\Dto\Objects\Design\DesignStatusTzkTableDto;
use App\Dto\Objects\Design\UpdateFromTableDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Facades\CipherLogicFacade;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Design\DesignStatusTzk;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Design\DesignStatusTzkRepositoryInterface;
use App\Traits\UpdateTableInterface;
use App\Traits\UpdateTableTrait;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class StatusTzkService implements UpdateTableInterface
{
    use UpdateTableTrait;

    public function __construct(
        protected DesignStatusTzkRepositoryInterface $repository
    ) {
    }

    public function store(DesignStatusTzkDto $dto, ObjectModel $objectModel): void
    {
        $element = $this->repository->store($dto, $objectModel);
        $this->saveFile($element, SaveFileDto::from(['file' => $dto->file]));
        if ($dto->fileRemark) {
            $this->saveRemark($element, SaveFileDto::from(['file' => $dto->fileRemark]));
        }
        CipherLogicFacade::saveParent($element);
    }

    private function saveFile(DesignStatusTzk $designStatusTzk, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = $this->writeFile($designStatusTzk, $dto);
            $designStatusTzk->file_path = $file->path;
            $designStatusTzk->file_name = CipherLogicFacade::getName($file->name);
            $designStatusTzk->save();
        }
    }

    private function saveRemark(DesignStatusTzk $designStatusTzk, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = $this->writeFile($designStatusTzk, $dto, 'remark');
            $designStatusTzk->file_remark_path = $file->path;
            $designStatusTzk->file_remark_name = $file->name;
            $designStatusTzk->save();
        }
    }

    private function writeFile(DesignStatusTzk $designStatusTzk, SaveFileDto $dto, string $column = 'file'): FileInfoDto
    {
        return FileSystemFacade::storeFileInfo($dto->file, 'design_status_tzk', "$column/$designStatusTzk->id");
    }

    public function update(DesignStatusTzk $statusTzk, DesignStatusTzkDto $dto): void
    {
        $this->repository->update($statusTzk, $dto);
        if ($dto->file) {
            $filePath = $statusTzk->getRawOriginal('file_path');
            if ($filePath) {
                $this->deleteFile($statusTzk, $filePath);
            }
            $this->saveFile($statusTzk, SaveFileDto::from(['file' => $dto->file]));
        }
        if ($dto->fileRemark) {
            $fileRemarkPath = $statusTzk->getRawOriginal('file_remark_path');
            if ($fileRemarkPath) {
                $this->deleteFile($statusTzk, $fileRemarkPath);
            }
            $this->saveRemark($statusTzk, SaveFileDto::from(['file' => $dto->fileRemark]));
        }
    }


    public function move(DesignStatusTzk $designStatusTzk): void
    {
        CipherLogicFacade::move($designStatusTzk);
    }


    public function destroy(DesignStatusTzk $designStatusTzk)
    {
        $siblings = $this->repository->getElementByCipher($designStatusTzk);
        if ($designStatusTzk->parent_id === null && $siblings->isNotEmpty()) {
            $newParent = $siblings->sortByDesc('version')->first();
            $newParent->parent_id = null;
            $newParent->save();
            $this->repository->updateParent($newParent);
        }

        $filePath = $designStatusTzk->getRawOriginal('file_path');
        $fileRemarkPath = $designStatusTzk->getRawOriginal('file_remark_path');
        $this->deleteFile($designStatusTzk, $filePath);
        $this->deleteFile($designStatusTzk, $fileRemarkPath);
        $designStatusTzk->delete();
    }

    private function deleteFile(DesignStatusTzk $designStatusTzk, ?string $filePath): void
    {
        if ($filePath) {
            $isUsed = $this->repository->isFileUsed($designStatusTzk, $filePath);
            if (!$isUsed) {
                $disk = FileSystemFacade::getDisk($filePath);
                FileSystemFacade::deleteFile($disk);
            }
        }
    }

    public function datatable(DesignStatusTzkTableDto $request, ObjectModel $objectModel, string $draft): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel, $draft === 'draft'))
            ->setTransformer(function (DesignStatusTzk $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $this->applyFilters($query, $request);
            });
    }

    private function applyFilters(Builder $query, DesignStatusTzkTableDto $request): void
    {
        if ($request->search !== null) {
            $search = prepare_keyword($request->search);
            $query->where(function (Builder $subQuery) use ($search, $request) {
                $subQuery->whereRaw("cipher like ?", [$search])
                    ->orWhere('version', '=', $request->search);
            });
        }

        if ($request->statusTzkId) {
            $query->where('status_tzk_id', '=', $request->statusTzkId);
        }

        if ($request->statusComplete) {
            $query->where('status_completed', '=', $request->statusComplete);
        }

        if ($request->periodDto->start) {
            $query->where('created_at', '>=', $request->periodDto->start);
        }

        if ($request->periodDto->end) {
            $query->where('created_at', '<=', $request->periodDto->end);
        }
    }
}
