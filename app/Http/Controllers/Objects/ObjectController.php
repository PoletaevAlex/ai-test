<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects;

use App\Dto\Objects\Information\ParameterTownDto;
use App\Dto\Objects\Information\UpdateCostCardDto;
use App\Dto\Objects\Information\UpdateDataBankDto;
use App\Dto\Objects\UpdateUserDataDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Objects\Information\UpdateParameterTownRequest;
use App\Http\Requests\Objects\ObjectRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\UpdateDesignDataBankDto;
use App\Dto\Objects\Information\CostCardDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Dto\Objects\ObjectDto;

use App\Http\Requests\Objects\UpdateUserDataRequest;
use App\Models\Objects\Information\ParameterTown;
use App\Services\Objects\ObjectService;
use App\Repositories\Objects\ObjectRepositoryInterface;

use App\Models\Objects\ObjectModel;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Objects\Information\UpdateCostCardRequest;
use App\Http\Requests\Objects\Information\UpdateDataBankRequest;
use App\Http\Requests\Objects\Information\UpdateDesignDataBankRequest;

class ObjectController extends Controller
{
    public function __construct(
        protected ObjectService $service,
        protected ObjectRepositoryInterface $repository
    )
    {}

    public function list(): JsonResponse
    {
        $this->authorize('objects_read');
        return response()->json($this->repository->getList());
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    public function edit(ObjectModel $objectModel): JsonResponse
    {
        return response()->json($this->service->edit($objectModel));
    }

    public function show(ObjectModel $objectModel): JsonResponse
    {
        return response()->json($this->service->show($objectModel));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectRequest $request): void
    {
        $this->authorize('objects_create');
        $this->service->store(ObjectDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, ObjectRequest $request): JsonResponse
    {
        $this->authorize('objects_update');
        return response()->json($this->service->update($objectModel, ObjectDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel): void
    {
        $this->authorize('objects_destroy');
        $this->service->destroy($objectModel);
    }

    public function getUserData(ObjectModel $objectModel): JsonResponse
    {
        return response()->json($objectModel);
    }

    public function updateUserData(ObjectModel $objectModel, UpdateUserDataRequest $request): void
    {
        $this->repository->update($objectModel, UpdateUserDataDto::from($request->validated()));
    }

    public function updateParameterTown(ObjectModel $objectModel, UpdateParameterTownRequest $request): void
    {
        $this->repository->update($objectModel, ParameterTownDto::from($request));
    }

    public function getDataBankData(ObjectModel $objectModel): JsonResponse
    {
        return response()->json($this->repository->getTzkDataBank($objectModel));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function updateDataBank(ObjectModel $objectModel, UpdateDataBankRequest $request): void
    {
        $this->authorize('designStatusTzk_update');
        $this->repository->updateTzkDataBank($objectModel, UpdateDataBankDto::from($request->validated()));
    }

    public function getDesignDataBankData(ObjectModel $objectModel): JsonResponse
    {
        return response()->json($this->repository->getDesignDataBank($objectModel));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function updateDesignDataBank(ObjectModel $objectModel, UpdateDesignDataBankRequest $request): void
    {
        $this->authorize('designDocument_update');
        $this->repository->updateDesignDataBank($objectModel, UpdateDesignDataBankDto::from($request->validated()));
    }

    public function getCostCard(ObjectModel $objectModel): JsonResponse
    {
        return response()->json($this->repository->getCostCard($objectModel));
    }

    public function updateCostCard(ObjectModel $objectModel, UpdateCostCardRequest $request): void
    {
        $this->authorize('estimate_update');
        $this->service->updateCostCard($objectModel, CostCardDto::from($request->validated()));
    }

    public function destroyCostCard(ObjectModel $objectModel): void
    {
        $this->authorize('estimate_update');
        $this->service->destroyCostCard($objectModel);
    }
}
