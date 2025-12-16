<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\StatusEstimateTableRequest;
use App\Http\Requests\ReferenceBooks\StatusEstimateRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusEstimateTableDto;
use App\Dto\ReferenceBooks\StatusEstimateDto;

use App\Services\ReferenceBooks\StatusEstimateService;
use App\Repositories\ReferenceBooks\StatusEstimateRepositoryInterface;

use App\Models\ReferenceBooks\StatusEstimate;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class StatusEstimateController extends Controller
{
    public function __construct(
        protected StatusEstimateService $service,
        protected StatusEstimateRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('statusEstimates_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(StatusEstimateRequest $request): void
    {
        $this->authorize('statusEstimates_create');
        $this->repository->store(StatusEstimateDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(StatusEstimate $statusEstimate, StatusEstimateRequest $request): void
    {
        $this->authorize('statusEstimates_update');
        $this->repository->update($statusEstimate, StatusEstimateDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(StatusEstimate $statusEstimate): void
    {
        $this->authorize('statusEstimates_destroy');
        $this->service->destroy($statusEstimate);
    }
}
