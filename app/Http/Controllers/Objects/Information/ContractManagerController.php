<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\DataBanks\FileStoreDto;
use App\Dto\DataBanks\TemplateFileStoreDto;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\DataBanks\FileRequest;
use App\Http\Requests\Objects\Information\ContractManagerRequest;

use App\Dto\Objects\Information\ContractManagerDto;

use App\Models\Objects\ObjectModel;
use App\Services\Objects\Information\ContractManagerService;
use App\Repositories\Objects\Information\ContractManagerRepositoryInterface;

use App\Models\Objects\Information\ContractManager;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\DataBanks\TemplateFileRequets;

class ContractManagerController extends Controller
{
    public function __construct(
        protected ContractManagerService $service,
        protected ContractManagerRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseTableRequest $request): JsonResponse
    {
        $this->authorize('contractManager_read');
        return $this->service->datatable($objectModel, BaseTableDto::from($request))->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, ContractManagerRequest $request): void
    {
        $this->authorize('contractManager_create');
        $this->service->store($objectModel, ContractManagerDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, ContractManager $contractManager): void
    {
        $this->authorize('contractManager_destroy');
        $this->service->destroy($contractManager);
    }

    public function storeFile(ObjectModel $objectModel, ContractManager $contractManager, TemplateFileRequets $request): JsonResponse
    {
        return response()->json($this->service->storeFile($objectModel,$contractManager, TemplateFileStoreDto::from($request->validated())));
    }

    public function deleteFile(ObjectModel $objectModel, ContractManager $contractManager, int $id): void
    {
        $this->service->deleteFile($contractManager, $id);
    }
}
