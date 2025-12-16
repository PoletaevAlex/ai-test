<?php
declare(strict_types=1);

namespace App\Services\Objects\Expertise;

use App\Dto\Objects\Expertise\ExpertiseFileDto;
use App\Dto\Objects\Expertise\ExpertiseFileTableDto;
use App\Dto\Objects\Expertise\ExpertiseReminderDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Enums\Folders\CategoryEnum;
use App\Enums\Objects\Expertise\FolderEnum;
use App\Facades\CipherLogicFacade;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Design\DesignDocument;
use App\Models\Objects\Expertise\ExpertiseFile;
use App\Repositories\Folders\CategoryFolderRepositoryInterface;
use App\Repositories\Objects\Expertise\ExpertiseFileRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusFileRepositoryInterface;
use App\Repositories\Users\UserRepositoryInterface;
use App\Traits\UpdateTableInterface;
use App\Traits\UpdateTableTrait;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ExpertiseFileService implements UpdateTableInterface
{
    use UpdateTableTrait;

    public function __construct(
        protected ExpertiseFileRepositoryInterface $repository,
        protected UserRepositoryInterface $userRepository,
        protected StatusFileRepositoryInterface $statusFileRepository,
        protected CategoryFolderRepositoryInterface $categoryFolderRepository
    ) {
    }

    public function store(ExpertiseFileDto $dto): void
    {
        if($this->repository->isCipherClosed($dto)){
            return;
        }

        $element = $this->repository->store($dto);
        $this->saveFile($element, SaveFileDto::from(['file' => $dto->file]));
        CipherLogicFacade::saveParent($element);
        $this->repository->updateFolder($element);
    }

    private function saveFile(ExpertiseFile $expertiseFile, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            $file = FileSystemFacade::storeFileInfo($dto->file, 'expertise_file', "$expertiseFile->id");
            $expertiseFile->file_path = $file->path;
            $expertiseFile->file_name = CipherLogicFacade::getName($file->name);
            $expertiseFile->save();
        }
    }

    public function update(ExpertiseFile $expertiseFile, ExpertiseFileDto $dto): void
    {
        $this->repository->update($expertiseFile, $dto);

        if ($expertiseFile->date_close && Carbon::parse($expertiseFile->date_close)->lte(Carbon::today())) {
            return;
        }

        if ($dto->file) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($expertiseFile->getRawOriginal('file_path'))
            );
            $this->saveFile($expertiseFile, SaveFileDto::from(['file' => $dto->file]));
        }
        $this->repository->updateFolder($expertiseFile);
    }

    public function updateDateClose(ExpertiseReminderDto $dto): void
    {
        $this->userRepository->updateExpertiseReminder(Auth::user(), $dto);
        $expertiseFiles = ExpertiseFile::whereIn('id', $dto->expertiseFileIds)->get();

        foreach ($expertiseFiles as $expertiseFile) {
            $expertiseFile->update(['date_close' => $dto->dateClose]);
        }
    }

    public function destroy(ExpertiseFile $expertiseFile): void
    {
        if ($expertiseFile->getRawOriginal('file_path') !== null) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($expertiseFile->getRawOriginal('file_path'))
            );
        }

        $siblings = $this->repository->getElementByCipher($expertiseFile);
        if ($expertiseFile->parent_id === null && $siblings->isNotEmpty()) {
            $newParent = $siblings->sortByDesc('version')->first();
            $newParent->parent_id = null;
            $newParent->save();
            $this->repository->updateParent($newParent);
        }

        $expertiseFile->delete();
    }

    public function datatable(ExpertiseFileTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($dto))
            ->setTransformer(function (ExpertiseFile $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                $this->applyFilters($query, $dto);
            });
    }

    private function applyFilters(Builder $query, ExpertiseFileTableDto $request): void
    {
        if ($request->search !== null) {
            $search = prepare_keyword($request->search);
            $query->where(function (Builder $subQuery) use ($search, $request) {
                $subQuery
                    ->whereRaw("cipher like ?", [$search])
                    ->orWhereRaw("CAST(expertise_files.version AS TEXT) LIKE ?", [$search])
                    ->orWhereRaw('lower(users.name) like ?', [$search])
                    ->orWhereRaw('lower(category_folders.name) like ?', [$search]);
            });
        }
    }


    public function generateZip(array $idFiles): string
    {
        $expertiseFiles = ExpertiseFile::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('design_status_tzk');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'expertise_files_' . now()->format('Ymd_His') . '.zip';
        $zipPath = $tempDir . '/' . $zipFileName;
        $fullPath = $disk->path($zipPath);

        if ($zip->open($fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to create zip archive');
        }

        $addedFiles = 0;
        foreach ($expertiseFiles as $item) {
            $filePath = $item->getRawOriginal('file_path');
            if ($filePath == null) {
                continue;
            }
            $file = FileSystemFacade::getDisk($filePath);
            $file = Storage::disk($file->disk)->path($file->path);
            $zip->addFile($file, basename($file));
            $addedFiles++;
        }

        $zip->close();
        return $disk->path($zipPath);
    }

    public function cloneToExpertise(DesignDocument $designDocument): void
    {
        $status = $this->statusFileRepository->findByStatus($designDocument->statusDesign->system);
        $folder = $this->categoryFolderRepository->getBySystem($designDocument->categoryFolder->system, CategoryEnum::EXPERTISE_FILE->value);
        $element = $this->repository->store(
            ExpertiseFileDto::from([
                'cipher' => $designDocument->cipher,
                'part' => $designDocument->part,
                'version' => $designDocument->version,
                'status_file_id' => $status?->id,
                'category_folder_id' => $folder?->id,
                'object_id' => $designDocument->object_id,
            ])
        );
        $file = FileSystemFacade::getDisk($designDocument->getRawOriginal('file_path'));
        $element->file_path = FileSystemFacade::copyFile($file, 'expertise_file', "$designDocument->id");
        $element->file_name = $designDocument->file_name;
        $element->save();
        CipherLogicFacade::saveParent($element);
    }
}
