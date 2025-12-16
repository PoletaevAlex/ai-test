<?php
declare(strict_types=1);

namespace App\Services\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\DataBanks\FileStoreDto;
use App\Dto\DataBanks\TemplateFileStoreDto;
use App\Dto\Files\FileDiskDto;
use App\Dto\Objects\Information\ContractManagerDto;
use App\Dto\Users\FormationDataFileDto;
use App\Enums\Objects\ContractManagerTypeEnum;
use App\Facades\FileSystemFacade;
use App\Jobs\GenerateDocumentFromTemplate;
use App\Models\Objects\Information\ContractManager;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\ContractManagerRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ContractManagerService
{
    public function __construct(
        protected ContractManagerRepositoryInterface $repository
    ) {
    }

    public function store(ObjectModel $objectModel, ContractManagerDto $dto): void
    {
        $dataBanks = $this->repository->getAll($objectModel);
        $insertArray = $this->formattingArray(
            $dto->dataBanks,
            ContractManagerTypeEnum::DATA_BANK,
            $objectModel,
            $dataBanks
        )
            ->merge(
                $this->formattingArray(
                    $dto->users,
                    ContractManagerTypeEnum::USER,
                    $objectModel,
                    $dataBanks
                )
            );
        $this->repository->insertArray(
            $this->pasteNumber($insertArray, $objectModel)
        );
    }

    private function pasteNumber(Collection $collection, ObjectModel $objectModel): array
    {
        $lastNumber = $this->repository->getMaxNumberByObjectId($objectModel);
        return $collection->map(function ($item, $index) use ($lastNumber) {
            $item['number'] = $lastNumber + $index + 1;
            return $item;
        })->toArray();
    }

    private function formattingArray(array $items, ContractManagerTypeEnum $typeEnum, ObjectModel $objectModel, $dataBanks): Collection
    {
        $now = now();
        $id = $dataBanks->where('manager_type', $typeEnum->value)->pluck('manager_id');
        return collect($items)
            ->filter(fn($item) => !$id->contains($item))
            ->map(function ($item) use ($typeEnum, $objectModel, $now) {
                return [
                    'number' => 1,
                    'manager_id' => $item,
                    'manager_type' => $typeEnum->value,
                    'object_id' => $objectModel->id,
                    'created_at' => $now,
                    'updated_at' => $now
                ];
            });
    }

    public function destroy(ContractManager $contractManager)
    {
        //TODO удаление файлов
        $contractManager->delete();
    }

    public function storeFile(ObjectModel $objectModel, ContractManager $contractManager, TemplateFileStoreDto $dto): Collection
    {
        $arrayFile = $contractManager->array_files ?? collect([]);
        if ($dto->documentTemplateId !== null) {
            GenerateDocumentFromTemplate::dispatch(
                documentTemplateId: $dto->documentTemplateId,
                objectId: $objectModel->id,
                storagePath: 'contract_manager',
                model: $contractManager,
                user: Auth::user(),
                name: $dto->name
            );
            return $arrayFile->sortByDesc('id');
        }
        $path = FileSystemFacade::storeFile($dto->file, 'contract_manager', (string) $contractManager->id);
        $newFileDto = FileSystemFacade::getInfoFile(FormationDataFileDto::from([
            'name' => $dto->name,
            'id' => Carbon::now()->timestamp,
            'full_path' => route('href_document', FileSystemFacade::getDisk($path)->toArray()),
            'path' => $path,
            'file' => $dto->file,
            'date' => Carbon::now()->format('m.d.Y')
        ]));
        $arrayFile->push($newFileDto->toArray());
        $contractManager->array_files = $arrayFile;
        $contractManager->save();
        return $arrayFile->sortByDesc('id');
    }

    public function deleteFile(ContractManager $contractManager, int $id): void
    {
        $files = collect($contractManager->array_files);
        $deleteFile = $files->where('id', $id)->first();
        FileSystemFacade::deleteFile(FileDiskDto::from(
            FileSystemFacade::getDisk($deleteFile['path'])
        ));
        $contractManager->array_files = $files->filter(fn($item) => $item['id'] !== $id);
        $contractManager->save();
    }

    public function datatable(ObjectModel $objectModel, BaseTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (ContractManager $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                //TODO поиск
            });
    }
}
