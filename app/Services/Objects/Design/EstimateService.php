<?php
declare(strict_types=1);

namespace App\Services\Objects\Design;

use App\Dto\Files\FileInfoDto;
use App\Dto\Objects\Design\EstimateDto;
use App\Dto\Objects\Design\EstimateTableDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Facades\CipherLogicFacade;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Design\DocumentDkn;
use App\Models\Objects\Design\Estimate;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Design\EstimateRepositoryInterface;
use App\Traits\UpdateTableInterface;
use App\Traits\UpdateTableTrait;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class EstimateService implements UpdateTableInterface
{
    use UpdateTableTrait;

    public function __construct(
        protected EstimateRepositoryInterface $repository
    )
    {}

    public function store(ObjectModel $objectModel, EstimateDto $dto)
    {
        $element = $this->repository->store($dto, $objectModel);
        $this->saveFile($element, SaveFileDto::from(['file' => $dto->file]));
        if ($dto->fileRemark) {
            $this->saveRemark($element, SaveFileDto::from(['file' => $dto->fileRemark]));
        }
        CipherLogicFacade::saveParent($element);
    }

    private function saveFile(Estimate $estimate, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = $this->writeFile($estimate, $dto);
            $estimate->file_path = $file->path;
            $estimate->file_name = CipherLogicFacade::getName($file->name);
            $estimate->save();
        }
    }

    private function saveRemark(Estimate $estimate, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = $this->writeFile($estimate, $dto, 'remark');
            $estimate->file_remark_path = $file->path;
            $estimate->file_remark_name = $file->name;
            $estimate->save();
        }
    }

    private function writeFile(Estimate $estimate, SaveFileDto $dto, string $column = 'file'): FileInfoDto
    {
        return FileSystemFacade::storeFileInfo($dto->file, 'estimate', "$column/$estimate->id");
    }

    public function update(Estimate $estimate, EstimateDto $dto)
    {
        $this->repository->update($estimate, $dto);
        if ($dto->file) {
            $filePath = $estimate->getRawOriginal('file_path');
            if ($filePath) {
                $this->deleteFile($estimate, $filePath);
            }
            $this->saveFile($estimate, SaveFileDto::from(['file' => $dto->file]));
        }
        if ($dto->fileRemark) {
            $fileRemarkPath = $estimate->getRawOriginal('file_remark_path');
            if ($fileRemarkPath) {
                $this->deleteFile($estimate, $fileRemarkPath);
            }
            $this->saveRemark($estimate, SaveFileDto::from(['file' => $dto->fileRemark]));
        }
    }

    public function destroy(Estimate $estimate)
    {
        $siblings = $this->repository->getElementByCipher($estimate);
        if ($estimate->parent_id === null && $siblings->isNotEmpty()) {
            $newParent = $siblings->sortByDesc('version')->first();
            $newParent->parent_id = null;
            $newParent->save();
            $this->repository->updateParent($newParent);
        }

        $filePath = $estimate->getRawOriginal('file_path');
        $fileRemarkPath = $estimate->getRawOriginal('file_remark_path');
        $this->deleteFile($estimate, $filePath);
        $this->deleteFile($estimate, $fileRemarkPath);
        $estimate->delete();
    }

    private function deleteFile(Estimate $estimate, ?string $filePath): void
    {
        if ($filePath) {
            $isUsed = $this->repository->isFileUsed($estimate, $filePath);
            if (!$isUsed) {
                $disk = FileSystemFacade::getDisk($filePath);
                FileSystemFacade::deleteFile($disk);
            }
        }
    }

    public function datatable(EstimateTableDto $request, ObjectModel $objectModel, string $draft): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel, $draft === 'draft'))
            ->setTransformer(function (Estimate $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $this->applyFilters($query, $request);
            });
    }

    public function move(Estimate $estimate): void
    {
        CipherLogicFacade::move($estimate);
    }

    private function applyFilters(Builder $query, EstimateTableDto $request): void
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
