<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Design;

use App\Dto\Objects\Design\DesignStatusTzkDataBankDto;
use App\Dto\Objects\Design\UpdateFromTableDto;
use App\Http\Requests\Objects\Design\StatusTzkTableRequest;
use App\Http\Requests\Objects\Design\DesignStatusTzkRequest;

use App\Dto\Objects\Design\DesignStatusTzkTableDto;
use App\Dto\Objects\Design\DesignStatusTzkDto;

use App\Http\Requests\Objects\Design\UpdateFromTableRequest;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Design\StatusTzkService;
use App\Repositories\Objects\Design\DesignStatusTzkRepositoryInterface;

use App\Models\Objects\Design\DesignStatusTzk;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Objects\Design\DesignStatusTzkDataBankRequest;
use App\Repositories\Objects\ObjectRepositoryInterface;

class DesignStatusTzkController extends Controller
{
    public function __construct(
        protected StatusTzkService $service,
        protected DesignStatusTzkRepositoryInterface $repository,
        protected ObjectRepositoryInterface $objectRepository
    ) {
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, string $draft, StatusTzkTableRequest $request): JsonResponse
    {
        $this->authorize('designStatusTzk_read');
        return $this->service->datatable(DesignStatusTzkTableDto::from($request), $objectModel, $draft)->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, DesignStatusTzkRequest $request): void
    {
        $this->authorize('designStatusTzk_create');
        $this->service->store(DesignStatusTzkDto::from($request->validated()), $objectModel);
    }


    public function updateFromTable(ObjectModel $objectModel, DesignStatusTzk $designStatusTzk, UpdateFromTableRequest $request): void
    {
        $this->authorize('designStatusTzk_update');
        $this->service->updateFromTable($designStatusTzk, UpdateFromTableDto::from($request->validated()));
    }

    public function move(ObjectModel $objectModel, DesignStatusTzk $designStatusTzk): void
    {
        $this->authorize('designStatusTzk_update');
        $this->service->move($designStatusTzk);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, DesignStatusTzk $designStatusTzk, DesignStatusTzkRequest $request): void
    {
        $this->authorize('designStatusTzk_update');
        $this->service->update($designStatusTzk, DesignStatusTzkDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, DesignStatusTzk $designStatusTzk): void
    {
        $this->authorize('designStatusTzk_destroy');
        $this->service->destroy($designStatusTzk);
    }

}
