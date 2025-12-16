<?php
declare(strict_types=1);

namespace App\Services\Objects\Design;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Design\AccessLetterDto;
use App\Dto\Objects\Design\AccessLetterTemplateDataDto;
use App\Facades\FileSystemFacade;
use App\Jobs\GenerateDocumentFromTemplate;
use App\Models\Objects\Design\AccessLetter;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Design\AccessLetterRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use ZipArchive;

class AccessLetterService
{
    public function __construct(
        protected AccessLetterRepositoryInterface $repository
    ) {
    }

    public function store(AccessLetterDto $dto): void
    {
        $accessLetter = $this->repository->store($dto);
        GenerateDocumentFromTemplate::dispatch(
            documentTemplateId: $dto->documentTemplateId,
            objectId: $dto->objectId,
            storagePath: 'access_letter',
            model: $accessLetter,
            user: Auth::user(),
            additionalData: AccessLetterTemplateDataDto::from(
                [
                    'fio' => $dto->fio,
                    'passport' => $dto->passportSeries
                ]
            )
        );
    }

    public function destroy(AccessLetter $accessLetter): void
    {
        if ($file = $accessLetter->getRawOriginal('file')) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($file)
            );
        }
        $accessLetter->delete();
    }

    public function datatable(ObjectModel $objectModel, BaseTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (AccessLetter $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                $query->when($dto->search !== null, function ($query) use ($dto) {
                    $search = prepare_keyword($dto->search);
                    $query->whereRaw("to_char(created_at, 'DD.MM.YYYY') like ?", [$search]);
                });
            });
    }

    public function generateZip(array $idFiles): string
    {
        $accessLetters = AccessLetter::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('access_letter');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'access_letter_' . now()->format('Ymd_His') . '.zip';
        $zipPath = $tempDir . '/' . $zipFileName;
        $fullPath = $disk->path($zipPath);

        if ($zip->open($fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to create zip archive');
        }

        $addedFiles = 0;
        foreach ($accessLetters as $item) {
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