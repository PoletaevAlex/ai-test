<?php

declare(strict_types=1);

namespace App\Services\Files;

use App\Dto\Files\FileDiskDto;
use App\Dto\Files\FileInfoDto;
use App\Dto\Files\FolderDto;
use App\Dto\Users\FormationDataFileDto;
use App\Dto\Users\SaveFileDto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileSystemService implements FileSystemInterface
{
    public function deleteFile(FileDiskDto $dto): void
    {
        if (!Storage::disk($dto->disk)->exists($dto->path)) {
            return;
        }
        Storage::disk($dto->disk)->delete($dto->path);
    }

    public function deleteFolder(FolderDto $dto): void
    {
        if (!Storage::disk($dto->disk)->exists($dto->path)) {
            return;
        }
        Storage::disk($dto->disk)->deleteDirectory($dto->path);
    }

    public function getDisk(string $path): FileDiskDto
    {
        $parts = explode('/', trim($path, '/'), 2);
        return FileDiskDto::from([
            'disk' => $parts[0],
            'path' => $parts[1]
        ]);
    }

    public function storeFile(UploadedFile $file, string $disk = 'public', string $path = ''): ?string
    {
        try {
            $fileName = $this->generateFileName($file);

            $fullPath = trim($path.'/'.$fileName, '/');

            Storage::disk($disk)->putFileAs(
                $path,
                $file,
                $fileName
            );

            return "/$disk/$fullPath";

        } catch (\Exception $e) {
            Log::channel('file_system_error')->info($e->getMessage());
            return null;
        }
    }

    public function storeFileInfo(UploadedFile $file, string $disk = 'public', string $path = ''): FileInfoDto
    {
        return FileInfoDto::from([
            'name' => $file->getClientOriginalName(),
            'path' => $this->storeFile($file, $disk, $path)
        ]);
    }

    protected function generateFileName(UploadedFile $file): string
    {
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $slug = Str::slug($originalName);
        $slug = Str::limit($slug, 20, '');
        $uuid = Str::random(8);

        return "{$slug}-{$uuid}.{$extension}";
    }

    public function getInfoFile(FormationDataFileDto $dto): SaveFileDto
    {
        return SaveFileDto::from([
            'original_name' => $dto->file->getClientOriginalName(),
            'extension'     => $dto->file->getClientOriginalExtension(),
            'mime_type'     => $dto->file->getClientMimeType(),
            'size_kb'       => $dto->file->getSize(),
            'id' => $dto->id,
            'name' => $dto->name,
            'path' => $dto->path,
            'fullPath' => $dto->fullPath,
            'date' => $dto->date
        ]);
    }

    public function copyFile(FileDiskDto $dto, string $disk = 'public', string $path = ''): ?string
    {
        $fileName = pathinfo($dto->path, PATHINFO_BASENAME);
        $newPath = trim($path.'/'.$fileName, '/');
        Storage::disk($disk)->put(
            $newPath,
            Storage::disk($dto->disk)->get($dto->path)
        );

        return "/$disk/$newPath";
    }
}
