<?php
declare(strict_types=1);

namespace App\Services\Contracts;

use App\Dto\Contracts\ContractDto;
use App\Dto\Contracts\ContractTableDto;
use App\Enums\Contracts\ContractTypeEnum;
use App\Models\Contracts\Contract;
use App\Models\Contracts\ContractBase;
use App\Models\Contracts\Subcontractor;
use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Services\Files\FileSystemInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use ZipArchive;

class ContractorsService
{
    public function __construct(
        protected ContractRepositoryInterface $repository,
        protected FileSystemInterface $fileSystem
    )
    {}

    public function store(ContractDto $dto): Contract
    {
        $element = $this->repository->store($dto);
        $element->file = $this->fileSystem->storeFile($dto->file, $element->type, "$element->number/avatars");
        $element->save();
        return $element;
    }

    public function update(int $contract, ContractDto $dto): void
    {
        $element = $this->repository->getByid($contract);
        $this->repository->update($element->id, $dto);
        if ($dto->file !== null) {
            $this->fileSystem->deleteFile(
                $this->fileSystem->getDisk($element->getRawOriginal('file'))
            );
            $element->file = $this->fileSystem->storeFile($dto->file, $element->type, "$element->number");
            $element->save();
        }
    }

    public function destroy(int $contract)
    {
        $element = $this->repository->getByid($contract);
        if ($element->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $element->delete();
    }

    public function datatable(ContractTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (Contract|Subcontractor $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $this->applyFilters($query, $request);
            });
    }

    private function applyFilters(Builder $query, ContractTableDto $dto): void
    {
        if ($dto->search !== null) {
            $search = prepare_keyword($dto->search);
            $searchNumber = prepare_keyword($dto->search, true);
            $query->whereRaw("lower(subject) like ? OR lower(contracts.number) like ?  OR lower(customers.fio) like ? OR
                lower(data_banks.fio) like ? OR amount::text like ?", [$search, $search, $search, $search, $searchNumber]);
        }

        if ($dto->period->start) {
            $query->where('date', '>=', $dto->period->start);
        }

        if ($dto->period->end) {
            $query->where('date', '<=', $dto->period->end);
        }

        if(count($dto->customer) > 0) {
            $query->whereIn('customers.id', $dto->customer);
        }

        if(count($dto->dataBank) > 0) {
            $query->whereIn('data_banks.id', $dto->dataBank);
        }

    }

    public function generateZip(array $idFiles): string
    {
        $contracts = ContractBase::whereIn('id', $idFiles)->get();

        $disk = Storage::disk(ContractTypeEnum::CONTRACT->value);
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'contracts_' . now()->format('Ymd_His') . '.zip';
        $zipPath = $tempDir . '/' . $zipFileName;
        $fullPath = $disk->path($zipPath);

        if ($zip->open($fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to create zip archive');
        }

        $addedFiles = 0;
        foreach ($contracts as $contract) {
            $filePath = $contract->getRawOriginal('file');
            $file = $this->fileSystem->getDisk($filePath);
            $file = Storage::disk($file->disk)->path($file->path);
            $zip->addFile($file, basename($file));
            $addedFiles++;
        }

        $zip->close();
        return $disk->path($zipPath);
    }
}
