<?php
declare(strict_types=1);

namespace App\Services\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Information\IrdDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Information\Ird;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\IrdRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use ZipArchive;

class IrdService
{
    public function __construct(
        protected IrdRepositoryInterface $repository
    )
    {}

    public function store(IrdDto $dto): void
    {
        $ird = $this->repository->store($dto);
        if ($dto->file !== null) {
            $this->saveFile($ird, SaveFileDto::from(['file' => $dto->file]));
        }
    }

    public function update(Ird $ird, IrdDto $dto): void
    {
        $this->repository->update($ird, $dto);
        if ($dto->file !== null) {
            $this->saveFile($ird, SaveFileDto::from(['file' => $dto->file]));
        }
    }

    public function saveFile(Ird $ird, SaveFileDto $dto): void
    {
        if ($file = $ird->getRawOriginal('file') !== null) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($file)
            );
        }
        $file = FileSystemFacade::storeFileInfo($dto->file, 'ird_documents', "$ird->id");
        $ird->file = $file->path;
        $ird->name_file = $file->name;
        $ird->save();
    }

    public function destroy(Ird $ird): void
    {
        if ($file = $ird->getRawOriginal('file')) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($file)
            );
        }
        $ird->delete();
    }


    public function datatable(ObjectModel $objectModel, BaseTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (Ird $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                $query->when($dto->search !== null, function (Builder $query) use ($dto){
                    $search = prepare_keyword($dto->search);
                    $query->whereRaw("lower(name) like ? ", [$search]);
                });
            });
    }

    public function generateZip(array $idFiles): string
    {
        $ird = Ird::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('ird_documents');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'ird_' . now()->format('Ymd_His') . '.zip';
        $zipPath = $tempDir . '/' . $zipFileName;
        $fullPath = $disk->path($zipPath);

        if ($zip->open($fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to create zip archive');
        }

        $addedFiles = 0;
        foreach ($ird as $item) {
            $filePath = $item->getRawOriginal('file');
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
}
