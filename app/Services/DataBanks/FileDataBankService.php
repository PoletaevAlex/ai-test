<?php

declare(strict_types=1);

namespace App\Services\DataBanks;

use App\Dto\DataBanks\FileStoreDto;
use App\Dto\Files\FileDiskDto;
use App\Dto\Users\FormationDataFileDto;
use App\Models\DataBanks\DataBank;
use App\Services\Files\FileSystemInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class FileDataBankService
{
    public function __construct(protected FileSystemInterface $fileSystem)
    {}

    public function storeFile(DataBank $dataBank, FileStoreDto $dto): Collection
    {
        $arrayFile = $dataBank->array_files ?? [];
        $path = $this->fileSystem->storeFile($dto->file, $dataBank->type, (string) $dataBank->number);
        $newFileDto = $this->fileSystem->getInfoFile(FormationDataFileDto::from([
            'name' => $dto->name,
            'id' => Carbon::now()->timestamp,
            'full_path' => route('href_document', $this->fileSystem->getDisk($path)->toArray()),
            'path' => $path,
            'file' => $dto->file,
            'date' => Carbon::now()->format('m.d.Y')
        ]));
        array_push($arrayFile, $newFileDto->toArray());
        $dataBank->array_files = $arrayFile;
        $dataBank->save();
        return collect($arrayFile)->sortByDesc('id');
    }

    public function deleteFile(DataBank $dataBank, int $id): void
    {
        $files = collect($dataBank->array_files);
        $deleteFile = $files->where('id', $id)->first();
        $this->fileSystem->deleteFile(FileDiskDto::from(
            $this->fileSystem->getDisk($deleteFile['path'])
        ));
        $dataBank->array_files = $files->filter(fn ($item) => $item['id'] !== $id);
        $dataBank->save();
    }
}
