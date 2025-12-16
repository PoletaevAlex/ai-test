<?php
declare(strict_types=1);

namespace App\Services\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\AdditionalAgreementDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Expertise\AdditionalAgreement;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Expertise\AdditionalAgreementRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use ZipArchive;

class AdditionalAgreementService
{
    public function __construct(
        protected AdditionalAgreementRepositoryInterface $repository
    ) {
    }

    public function store(AdditionalAgreementDto $dto)
    {
        $additionalAgreement = $this->repository->store($dto);
        if ($dto->file !== null) {
            $this->saveFile($additionalAgreement, SaveFileDto::from(['file' => $dto->file]));
        }
    }

    public function saveFile(AdditionalAgreement $additionalAgreement, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            if ($additionalAgreement->getRawOriginal('file') !== null) {
                FileSystemFacade::deleteFile(
                    FileSystemFacade::getDisk($additionalAgreement->getRawOriginal('file'))
                );
            }
            $file = FileSystemFacade::storeFileInfo($dto->file, 'additional_agreement', "$additionalAgreement->id");
            $additionalAgreement->file = $file->path;
            $additionalAgreement->file_name = $file->name;
            $additionalAgreement->save();
        }
    }

    public function update(AdditionalAgreement $additionalAgreement, AdditionalAgreementDto $dto)
    {
        $this->repository->update($additionalAgreement, $dto);
        if ($dto->file !== null) {
            $this->saveFile($additionalAgreement, SaveFileDto::from(['file' => $dto->file]));
        }
    }

    public function destroy(AdditionalAgreement $additionalAgreement)
    {
        $additionalAgreement->delete();
    }

    public function datatable(ObjectModel $objectModel, BaseSearchDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (AdditionalAgreement $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {

            });
    }

    public function generateZip(array $idFiles): string
    {
        $auctionDocs = AdditionalAgreement::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('additional_agreement');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'additional_agreement_' . now()->format('Ymd_His') . '.zip';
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
