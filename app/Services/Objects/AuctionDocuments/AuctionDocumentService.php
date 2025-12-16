<?php
declare(strict_types=1);

namespace App\Services\Objects\AuctionDocuments;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Information\AuctionDocumentDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Enums\Contracts\ContractTypeEnum;
use App\Enums\ExcelImportEnum;
use App\Enums\Objects\AuctionDocumentEnum;
use App\Facades\FileSystemFacade;
use App\Imports\Objects\GanttImport;
use App\Jobs\ProcessExcelImport;
use App\Models\Contracts\ContractBase;
use App\Models\Objects\AuctionDocuments\AuctionDocument;
use App\Models\Objects\DataTemplate;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\AuctionDocumentRepositoryInterface;
use App\Services\Files\FileSystemInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use ZipArchive;

class AuctionDocumentService
{
    public function __construct(
        protected AuctionDocumentRepositoryInterface $repository,
        protected FileSystemInterface $fileSystem
    )
    {}

    public function save(AuctionDocumentDto $dto): void
    {
        $auctionDoc = $this->repository->getByName($dto->name, $dto->objectId);
        if ($auctionDoc === null) {
            $this->store($dto);
            return;
        }
        $this->update($auctionDoc, $dto);
    }

    private function store(AuctionDocumentDto $dto): void
    {
        $auctionDoc = $this->repository->store($dto);
        if ($dto->file !== null) {
            $this->saveFile($auctionDoc, SaveFileDto::from(['file' => $dto->file]));
        }
    }

    public function update(AuctionDocument $auctionDocument, AuctionDocumentDto $dto): void
    {
        $this->repository->update($auctionDocument, $dto);
        if ($dto->file !== null) {
            $this->saveFile($auctionDocument, SaveFileDto::from(['file' => $dto->file]));
        }
    }

    public function saveFile(AuctionDocument $auctionDocument, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            if ($auctionDocument->system === AuctionDocumentEnum::SHORT_NAME->value) {
                $extension = strtolower($dto->file->getClientOriginalExtension());

                if (!in_array($extension, ['xls', 'xlsx'])) {
                    throw ValidationException::withMessages(['file' => __('validation/objects.auction_doc_error')]);
                }
                $filePath = $dto->file->store('imports');
                ProcessExcelImport::dispatch(Auth::user(), ExcelImportEnum::AUCTION_GANTT->value, storage_path('app/' . $filePath),
                    ['object_id' => $auctionDocument->object_id]
                );
            }

            if ($auctionDocument->getRawOriginal('file') !== null) {
                $this->fileSystem->deleteFile(
                    $this->fileSystem->getDisk($auctionDocument->getRawOriginal('file'))
                );
            }
            $file = $this->fileSystem->storeFileInfo($dto->file, 'auction_documents', "$auctionDocument->id");
            $auctionDocument->file = $file->path;
            $auctionDocument->name_file = $file->name;
            $auctionDocument->save();
        }
    }

    public function destroy(AuctionDocument $auctionDocument): void
    {
        if ($auctionDocument->system !== null) {
            throw ValidationException::withMessages(['relation_exists' => __('auction_doc.destroy_element')]);
        }
        if ($file = $auctionDocument->getRawOriginal('file')) {
            $this->fileSystem->deleteFile(
                $this->fileSystem->getDisk($file)
            );
        }
        $auctionDocument->delete();
    }

    public function datatable(ObjectModel $objectModel, BaseTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (AuctionDocument $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                $query->when($dto->search !== null, function (Builder $query) use ($dto){
                    $search = prepare_keyword($dto->search);
                    $query->whereRaw("lower(name) like ? ", [$search]);
                });
            });
    }

    public function insertTemplate(ObjectModel $objectModel, DataTemplate $dataTemplate): void
    {
        $result = collect($dataTemplate->template)->map(function ($item, $key) use ($objectModel) {
            $item['number'] = $key + 1;
            $item['object_id'] = $objectModel->id;
            return $item;
        })->toArray();
        DB::transaction(function () use ($objectModel, $result) {
            $auctionDocument = AuctionDocument::where('object_id', $objectModel->id)->get();
            foreach ($auctionDocument as $item) {
                if ($filepath = $item->getRawOriginal('file')) {
                    FileSystemFacade::deleteFile(
                      FileSystemFacade::getDisk($filepath)
                    );
                }
            }
            AuctionDocument::where('object_id', $objectModel->id)->delete();
            DB::table('auction_documents')->insert($result);
        });
    }

    public function generateZip(array $idFiles): string
    {
        $auctionDocs = AuctionDocument::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('auction_documents');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'auction_documents_' . now()->format('Ymd_His') . '.zip';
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
