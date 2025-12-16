<?php
declare(strict_types=1);

namespace App\Services\Objects\Design;

use App\Dto\Files\FileDiskDto;
use App\Dto\Objects\Design\PhotoReportDto;
use App\Facades\FileSystemFacade;
use App\Models\Objects\Design\PhotoReport;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Design\PhotoReportRepositoryInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Spatie\Image\Enums\Fit;
use Spatie\Image\Image;
use ZipArchive;

class PhotoReportService
{
    public function __construct(
        protected PhotoReportRepositoryInterface $repository
    ) {
    }

    public function store(ObjectModel $objectModel, PhotoReportDto $dto): void
    {
        foreach ($dto->photos as $photo) {
            $photoReport = PhotoReport::create(['object_id' => $objectModel->id]);

            $fileInfo = FileSystemFacade::storeFileInfo(
                $photo,
                'photo_report',
                (string) $photoReport->id
            );

            $previewPath = $this->createAndStorePreview(
                FileSystemFacade::getDisk($fileInfo->path)
            );

            $photoReport->photo = $fileInfo->path;
            $photoReport->preview = $previewPath;
            $photoReport->save();
        }
    }

    private function createAndStorePreview(FileDiskDto $diskDto): ?string
    {
        try {
            $sourceAbsolutePath = Storage::disk('photo_report')->path($diskDto->path);
            $previewName = 'preview_' . basename($diskDto->path);
            $relativePath = dirname($diskDto->path) . "/$previewName";
            $absolutePath = Storage::disk('photo_report')->path($relativePath);

            Image::load($sourceAbsolutePath)
                ->fit(Fit::Crop, 300, 300)
                ->save($absolutePath);

            return "/photo_report/$relativePath";

        } catch (\Throwable $e) {
            Log::error('[Preview Gen] Error: ' . $e->getMessage());
            return null;
        }
    }

    public function destroy(PhotoReport $photoReport): void
    {
        if ($photo = $photoReport->getRawOriginal('photo')) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($photo)
            );
        }
        if ($preview = $photoReport->getRawOriginal('preview')) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($preview)
            );
        }
        $photoReport->delete();
    }

    public function generateZip(ObjectModel $objectModel): string
    {
        $photoReports = PhotoReport::where('object_id', $objectModel->id)->get();

        $disk = Storage::disk('photo_report');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'photo_report_' . now()->format('Ymd_His') . '.zip';
        $zipPath = $tempDir . '/' . $zipFileName;
        $fullPath = $disk->path($zipPath);

        if ($zip->open($fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to create zip archive');
        }

        $addedFiles = 0;
        foreach ($photoReports as $item) {
            $filePath = $item->getRawOriginal('photo');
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
