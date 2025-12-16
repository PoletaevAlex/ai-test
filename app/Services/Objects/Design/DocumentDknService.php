<?php
declare(strict_types=1);

namespace App\Services\Objects\Design;

use App\Dto\Files\FileInfoDto;
use App\Dto\Objects\Design\DocumentDknDto;
use App\Dto\Objects\Design\DocumentDknTableDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Facades\CipherLogicFacade;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Design\DocumentDkn;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Design\DocumentDknRepositoryInterface;
use App\Traits\UpdateTableInterface;
use App\Traits\UpdateTableTrait;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class DocumentDknService implements UpdateTableInterface
{
    use UpdateTableTrait;

    public function __construct(
        protected DocumentDknRepositoryInterface $repository
    ) {
    }

    public function store(DocumentDknDto $dto, ObjectModel $objectModel)
    {
        $element = $this->repository->store($dto, $objectModel);
        $this->saveFile($element, SaveFileDto::from(['file' => $dto->file]));
        if ($dto->fileRemark) {
            $this->saveRemark($element, SaveFileDto::from(['file' => $dto->fileRemark]));
        }
        CipherLogicFacade::saveParent($element);
    }

    private function saveFile(DocumentDkn $documentDkn, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = $this->writeFile($documentDkn, $dto);
            $documentDkn->file_path = $file->path;
            $documentDkn->file_name = CipherLogicFacade::getName($file->name);
            $documentDkn->save();
        }
    }

    private function saveRemark(DocumentDkn $documentDkn, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = $this->writeFile($documentDkn, $dto, 'remark');
            $documentDkn->file_remark_path = $file->path;
            $documentDkn->file_remark_name = $file->name;
            $documentDkn->save();
        }
    }

    private function writeFile(DocumentDkn $documentDkn, SaveFileDto $dto, string $column = 'file'): FileInfoDto
    {
        return FileSystemFacade::storeFileInfo($dto->file, 'document_dkn', "$column/$documentDkn->id");
    }

    public function update(DocumentDkn $documentDkn, DocumentDknDto $dto)
    {
        $this->repository->update($documentDkn, $dto);
        if ($dto->file) {
            $filePath = $documentDkn->getRawOriginal('file_path');
            if ($filePath) {
                $this->deleteFile($documentDkn, $filePath);
            }
            $this->saveFile($documentDkn, SaveFileDto::from(['file' => $dto->file]));
        }
        if ($dto->fileRemark) {
            $fileRemarkPath = $documentDkn->getRawOriginal('file_remark_path');
            if ($fileRemarkPath) {
                $this->deleteFile($documentDkn, $fileRemarkPath);
            }
            $this->saveRemark($documentDkn, SaveFileDto::from(['file' => $dto->fileRemark]));
        }
    }

    public function move(DocumentDkn $documentDkn): void
    {
        CipherLogicFacade::move($documentDkn);
    }

    public function destroy(DocumentDkn $documentDkn)
    {
        $siblings = $this->repository->getElementByCipher($documentDkn);
        if ($documentDkn->parent_id === null && $siblings->isNotEmpty()) {
            $newParent = $siblings->sortByDesc('version')->first();
            $newParent->parent_id = null;
            $newParent->save();
            $this->repository->updateParent($newParent);
        }

        $filePath = $documentDkn->getRawOriginal('file_path');
        $fileRemarkPath = $documentDkn->getRawOriginal('file_remark_path');
        $this->deleteFile($documentDkn, $filePath);
        $this->deleteFile($documentDkn, $fileRemarkPath);
        $documentDkn->delete();
    }

    private function deleteFile(DocumentDkn $documentDkn, ?string $filePath): void
    {
        if ($filePath) {
            $isUsed = $this->repository->isFileUsed($documentDkn, $filePath);
            if (!$isUsed) {
                $disk = FileSystemFacade::getDisk($filePath);
                FileSystemFacade::deleteFile($disk);
            }
        }
    }

    public function datatable(DocumentDknTableDto $request, ObjectModel $objectModel, string $draft): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel, $draft === 'draft'))
            ->setTransformer(function (DocumentDkn $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $this->applyFilters($query, $request);
            });
    }

    private function applyFilters(Builder $query, DocumentDknTableDto $request): void
    {
        if ($request->search !== null) {
            $search = prepare_keyword($request->search);
            $query->where(function (Builder $subQuery) use ($search, $request) {
                $subQuery->whereRaw("cipher like ?", [$search])
                    ->orWhere('version', '=', $request->search);
            });
        }

        if ($request->status) {
            $query->where('status', '=', $request->status);
        }

        if ($request->statusCompleted) {
            $query->where('status_completed', '=', $request->statusCompleted);
        }

        if ($request->periodDto->start) {
            $query->where('created_at', '>=', $request->periodDto->start);
        }

        if ($request->periodDto->end) {
            $query->where('created_at', '<=', $request->periodDto->end);
        }
    }
}
