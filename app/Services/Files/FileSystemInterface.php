<?php

declare(strict_types=1);

namespace App\Services\Files;

use App\Dto\Files\FileDiskDto;
use App\Dto\Files\FileInfoDto;
use App\Dto\Files\FolderDto;
use App\Dto\Users\FormationDataFileDto;
use App\Dto\Users\SaveFileDto;
use Illuminate\Http\UploadedFile;

interface FileSystemInterface
{
    public function getDisk(string $path): FileDiskDto;

    public function deleteFile(FileDiskDto $dto): void;

    public function deleteFolder(FolderDto $dto): void;

    public function storeFile(UploadedFile $file, string $disk = 'public', string $path = ''): ?string;

    public function storeFileInfo(UploadedFile $file, string $disk = 'public', string $path = ''): FileInfoDto;

    public function getInfoFile(FormationDataFileDto $dto): SaveFileDto;

    public function copyFile(FileDiskDto $dto, string $disk = 'public', string $path = ''): ?string;
}
