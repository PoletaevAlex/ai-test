<?php
declare(strict_types=1);

namespace App\Services\Objects;

use App\Dto\Objects\Information\AuctionDocumentDto;
use App\Dto\Objects\Information\CostCardDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Dto\Objects\ObjectDto;
use App\Dto\TepReferenceBooks\TepReferenceBookDto;
use App\Enums\ExcelImportEnum;
use App\Enums\Objects\AuctionDocumentEnum;
use App\Facades\FileSystemFacade;
use App\Jobs\ProcessExcelImport;
use App\Models\Contracts\Contract;
use App\Models\Objects\ObjectModel;
use App\Models\ReferenceBooks\DocumentOpenObject;
use App\Repositories\Objects\Design\EstimateRepositoryInterface;
use App\Repositories\Objects\Information\AuctionDocumentRepositoryInterface;
use App\Repositories\Objects\ObjectRepositoryInterface;
use App\Repositories\TepReferenceBooks\TepReferenceBookRepositoryInterface;
use App\Services\Objects\Design\DesignProgressService;
use App\Services\Objects\Expertise\ExpertiseProgressService;
use App\Services\Objects\Information\ProgressService;
use App\Services\Objects\Information\TepService;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ObjectService
{
    public function __construct(
        protected ObjectRepositoryInterface $repository,
        protected AuctionDocumentRepositoryInterface $documentRepository,
        protected TepReferenceBookRepositoryInterface $tepRepository,
        protected TepService $tepService,
        protected ProgressService $progressService,
        protected DesignProgressService $designProgressService,
        protected EstimateRepositoryInterface $estimateRepository,
        protected ExpertiseProgressService $expertiseProgressService
    ) {
    }

    public function store(ObjectDto $dto): void
    {
        $object = $this->repository->store($dto);
        $this->documentRepository->store(AuctionDocumentDto::from([
            'object_id' => $object->id,
            'name' => __(sprintf('enums/auction_document.%s', AuctionDocumentEnum::SHORT_NAME->value)),
            'system' => AuctionDocumentEnum::SHORT_NAME->value
        ]));
        $tep = $this->tepRepository->getByAddress($object->address);
        if ($tep !== null) {
            $this->tepService->store($object, TepReferenceBookDto::from($tep->toArray()));
        }
        if ($dto->file !== null) {
            $this->saveFile($object, SaveFileDto::from(['file' => $dto->file]));
            return;
        }
        if ($dto->contractId !== null) {
            $this->copyFile($object, $object->contract);
        }
    }

    private function copyFile(ObjectModel $objectModel, Contract $contract): void
    {
        $file = FileSystemFacade::getDisk($contract->getRawOriginal('file'));
        $filePath = FileSystemFacade::copyFile($file, 'objects', "$objectModel->id");
        $objectModel->file = $filePath;
        $objectModel->save();
    }

    public function saveFile(ObjectModel $objectModel, SaveFileDto $dto): void
    {
        if ($dto->file !== null) {
            if ($objectModel->getRawOriginal('file') !== null) {
                FileSystemFacade::deleteFile(
                    FileSystemFacade::getDisk($objectModel->getRawOriginal('file'))
                );
            }
            $file = FileSystemFacade::storeFileInfo($dto->file, 'objects', "$objectModel->id");
            $objectModel->file = $file->path;
            $objectModel->save();
        }
    }

    public function edit(ObjectModel $objectModel): array
    {
        return $objectModel->only([
            'id',
            'customer_id',
            'contract_id',
            'subject',
            'county',
            'district',
            'address',
            'number',
            'date',
            'amount',
            'start_job',
            'end_job',
            'file',
            'length',
            'width',
            'count_object',
            'location'
        ]);
    }

    public function update(ObjectModel $objectModel, ObjectDto $dto): array
    {
        $this->repository->update($objectModel, $dto);
        if ($dto->file !== null) {
            $this->saveFile($objectModel, SaveFileDto::from(['file' => $dto->file]));
        }
        return $this->edit($objectModel->refresh());
    }

    public function destroy(ObjectModel $object)
    {
        //TODO подумать над удалением связанных сущностей
        $object->delete();
    }

    public function show(ObjectModel $objectModel): array
    {
        return [
            'count_document_open' => $objectModel->documentOpens()->whereNotNull('file')->count(),
            'openDocuments' => DocumentOpenObject::pluck('name'),
            'percent' => $this->progressService->getPercent($objectModel),
            'desighData' =>  $this->designProgressService->getData($objectModel),
            'expertiseData' => $this->expertiseProgressService->getData($objectModel)
        ];
    }

    public function updateCostCard(ObjectModel $objectModel, CostCardDto $dto): void
    {
        if ($dto->costCard !== null) {
            if ($objectModel->getRawOriginal('cost_card_file') !== null) {
                FileSystemFacade::deleteFile(
                    FileSystemFacade::getDisk($objectModel->getRawOriginal('cost_card_file'))
                );
            }
            $file = FileSystemFacade::storeFileInfo($dto->costCard, 'objects', "cost_cards/$objectModel->id");
            $objectModel->cost_card_file = $file->path;
            $objectModel->cost_card_file_name = $file->name;
            $objectModel->save();

            $this->estimateRepository->cleanCostData($objectModel);
            $filePath = $dto->costCard->store('imports');
            ProcessExcelImport::dispatch(
                Auth::user(), 
                ExcelImportEnum::COST_CARD->value, 
                storage_path('app/' . $filePath),
                ['object_id' => $objectModel->id] 
            );
        }
    }

    public function destroyCostCard(ObjectModel $objectModel): void
    {
        if ($file = $objectModel->getRawOriginal('cost_card_file')) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($file)
            );
        }
        $this->estimateRepository->cleanCostData($objectModel);
        $objectModel->cost_card_file = null;
        $objectModel->cost_card_file_name = null;
        $objectModel->save();
    }
}
