<?php
declare(strict_types=1);

namespace App\Services\Objects\Information;

use App\Dto\Objects\Information\ParameterTownFileDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Information\ParameterTown;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\ParameterTownRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use ZipArchive;

class ParameterTownService
{
    public function __construct(
        protected ParameterTownRepositoryInterface $repository
    )
    {}

    public function store(ObjectModel $objectModel, ParameterTownFileDto $dto): void
    {
        $element = $this->repository->store($dto);
        $this->saveFile($element, SaveFileDto::from(['file' => $dto->file]));
    }

    public function saveFile(ParameterTown $parameterTown, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            if ($parameterTown->getRawOriginal('file') !== null) {
                FileSystemFacade::deleteFile(
                    FileSystemFacade::getDisk($parameterTown->getRawOriginal('file'))
                );
            }
            $file = FileSystemFacade::storeFileInfo($dto->file, 'parameter_town', "$parameterTown->id");
            $parameterTown->file = $file->path;
            $parameterTown->file_name = $file->name;
            $parameterTown->save();
        }
    }

    public function update(ParameterTown $parameterTown, ParameterTownFileDto $dto)
    {
        $this->repository->update($parameterTown, $dto);
        $this->saveFile($parameterTown, $dto);
    }

    public function destroy(ParameterTown $parameterTown)
    {
        $parameterTown->delete();
    }

    public function datatable(ObjectModel $objectModel): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (ParameterTown $model) {
                return $model->toArray();
            });
    }

    public function generateZip(array $idFiles)
    {
        $auctionDocs = ParameterTown::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('parameter_town');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'parameter_town_' . now()->format('Ymd_His') . '.zip';
        $zipPath = $tempDir . '/' . $zipFileName;
        $fullPath = $disk->path($zipPath);

        if ($zip->open($fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to create zip archive');
        }

        $addedFiles = 0;
        foreach ($auctionDocs as $item) {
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
