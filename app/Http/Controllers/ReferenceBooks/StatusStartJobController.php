<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\StatusStartJobRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusStartJobDto;

use App\Services\ReferenceBooks\StatusStartJobService;
use App\Repositories\ReferenceBooks\StatusStartJobRepositoryInterface;

use App\Models\ReferenceBooks\StatusStartJob;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class StatusStartJobController extends Controller
{
    public function __construct(
        protected StatusStartJobService $service,
        protected StatusStartJobRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('statusStartJobs_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(StatusStartJobRequest $request): void
    {
        $this->authorize('statusStartJobs_create');
        $this->repository->store(StatusStartJobDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(StatusStartJob $statusStartJob, StatusStartJobRequest $request): void
    {
        $this->authorize('statusStartJobs_update');
        $this->repository->update($statusStartJob, StatusStartJobDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(StatusStartJob $statusStartJob): void
    {
        $this->authorize('statusStartJobs_destroy');
        $this->service->destroy($statusStartJob);
    }
}
