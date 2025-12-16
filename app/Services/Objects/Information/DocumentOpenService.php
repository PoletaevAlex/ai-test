<?php
declare(strict_types=1);

namespace App\Services\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\DocumentOpenDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Facades\FileSystemFacade;
use App\Jobs\GenerateDocumentFromTemplate;
use App\Models\Objects\Information\DocumentOpen;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\DocumentOpenRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use ZipArchive;

class DocumentOpenService
{
    public function __construct(
        protected DocumentOpenRepositoryInterface $repository,
    ) {
    }

    public function store(DocumentOpenDto $dto)
    {
        $documentOpen = $this->repository->store($dto);

        if ($dto->documentTemplateId !== null) {
            GenerateDocumentFromTemplate::dispatch(
                documentTemplateId: $dto->documentTemplateId,
                objectId: $dto->objectId,
                storagePath: 'document_open',
                model: $documentOpen,
                user: Auth::user()
            );
            return;
        }
        $this->saveFile($documentOpen, SaveFileDto::from(['file' => $dto->file]));
    }

    public function saveFile(DocumentOpen $documentOpen, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            if ($documentOpen->getRawOriginal('file') !== null) {
                FileSystemFacade::deleteFile(
                    FileSystemFacade::getDisk($documentOpen->getRawOriginal('file'))
                );
            }
            $file = FileSystemFacade::storeFileInfo($dto->file, 'document_open', "$documentOpen->id");
            $documentOpen->file = $file->path;
            $documentOpen->file_name = $file->name;
            $documentOpen->save();
        }
    }

    public function update(DocumentOpen $documentOpen, DocumentOpenDto $dto)
    {
        $this->repository->update($documentOpen, $dto);

        if ($dto->documentTemplateId !== null) {

            GenerateDocumentFromTemplate::dispatch(
                documentTemplateId: $dto->documentTemplateId,
                objectId: $dto->objectId,
                storagePath: 'document_open',
                model: $documentOpen,
                user: Auth::user()
            );
            return;
        }
        $this->saveFile($documentOpen, SaveFileDto::from(['file' => $dto->file]));
    }

    public function destroy(DocumentOpen $documentOpen)
    {
        $documentOpen->delete();
    }

    public function datatable(ObjectModel $objectModel, BaseSearchDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (DocumentOpen $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {

            });
    }

    public function generateZip(array $idFiles): string
    {
        $auctionDocs = DocumentOpen::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('document_open');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'document_open_' . now()->format('Ymd_His') . '.zip';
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
