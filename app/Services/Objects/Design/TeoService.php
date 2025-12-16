<?php
declare(strict_types=1);

namespace App\Services\Objects\Design;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Design\TeoDto;
use App\Dto\Objects\Design\TeoStatusDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Enums\Objects\Design\TeoStatusEnum;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Design\Teo;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Design\TeoRepositoryInterface;
use App\Services\Enums\EnumService;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use ZipArchive;

class TeoService
{
    public function __construct(
        protected TeoRepositoryInterface $repository,
        protected EnumService $enumService
    ) {
    }

    public function store(TeoDto $dto)
    {
        $teo = $this->repository->store($dto);
        $this->saveFile($teo, SaveFileDto::from(['file' => $dto->file]));
    }

    public function saveFile(Teo $teo, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            if ($teo->getRawOriginal('file') !== null) {
                FileSystemFacade::deleteFile(
                    FileSystemFacade::getDisk($teo->getRawOriginal('file'))
                );
            }
            $file = FileSystemFacade::storeFileInfo($dto->file, 'teo', "$teo->id");
            $teo->file = $file->path;
            $teo->file_name = $file->name;
            $teo->save();
        }
    }

    public function updateStatus(Teo $teo, TeoStatusDto $dto)
    {
        $this->repository->update($teo, $dto);
    }

    public function destroy(Teo $teo)
    {
        if ($file = $teo->getRawOriginal('file')) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($file)
            );
        }
        $teo->delete();
    }

    public function datatable(ObjectModel $objectModel, BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (Teo $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function ($query) use ($request) {
                    $search = $request->search;
                    $enumTranslation = $this->enumService->findByTranslation(TeoStatusEnum::class, 'enums/teo_status', $request->search);
                    $query->whereRaw("to_char(created_at, 'DD.MM.YYYY') like ?  ", [prepare_keyword($search)])
                        ->orWhereRaw("to_char(deadline, 'DD.MM.YYYY') like ?", [prepare_keyword($search)])
                        ->orWhereIn('status', $enumTranslation);
                });
            });
    }

    public function generateZip(array $idFiles): string
    {
        $auctionDocs = Teo::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('teo');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'teo_' . now()->format('Ymd_His') . '.zip';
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
