<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\CauseStopRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\CauseStopDto;

use App\Services\ReferenceBooks\CauseStopService;
use App\Repositories\ReferenceBooks\CauseStopRepositoryInterface;

use App\Models\ReferenceBooks\CauseStop;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class CauseStopController extends Controller
{
    public function __construct(
        protected CauseStopService $service,
        protected CauseStopRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('causeStops_read');
        return $this->service->datatable(BaseTableDto::from($request->validated()))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(CauseStopRequest $request): void
    {
        $this->authorize('causeStops_create');
        $this->repository->store(CauseStopDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(CauseStop $causeStop, CauseStopRequest $request): void
    {
        $this->authorize('causeStops_update');
        $this->repository->update($causeStop, CauseStopDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(CauseStop $causeStop): void
    {
        $this->authorize('causeStops_destroy');
        $this->service->destroy($causeStop);
    }
}
