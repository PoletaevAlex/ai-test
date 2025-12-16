<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Design;

use App\Dto\Objects\Design\UpdateFromTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Objects\Design\EstimateTableRequest;
use App\Http\Requests\Objects\Design\EstimateRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\EstimateTableDto;
use App\Dto\Objects\Design\EstimateDto;

use App\Http\Requests\Objects\Design\UpdateFromTableRequest;
use App\Models\Objects\Design\DocumentDkn;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Design\EstimateService;
use App\Repositories\Objects\Design\EstimateRepositoryInterface;

use App\Models\Objects\Design\Estimate;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class EstimateController extends Controller
{
    public function __construct(
        protected EstimateService $service,
        protected EstimateRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, string $draft, EstimateTableRequest $request): JsonResponse
    {
        $this->authorize('estimate_read');
        return $this->service->datatable(EstimateTableDto::from($request), $objectModel, $draft)->toJson();
    }


    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, EstimateRequest $request): void
    {
        $this->authorize('estimate_create');
        $this->service->store($objectModel, EstimateDto::from($request->validated()));
    }

    public function updateFromTable(ObjectModel $objectModel, Estimate $estimate, UpdateFromTableRequest $request): void
    {
        $this->authorize('estimate_update');
        $this->service->updateFromTable($estimate, UpdateFromTableDto::from($request->validated()));
    }

    public function move(ObjectModel $objectModel, Estimate $estimate): void
    {
        $this->authorize('estimate_update');
        $this->service->move($estimate);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, Estimate $estimate, EstimateRequest $request): void
    {
        $this->authorize('estimate_update');
        $this->service->update($estimate, EstimateDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel,Estimate $estimate): void
    {
        $this->authorize('estimate_destroy');
        $this->service->destroy($estimate);
    }
}
