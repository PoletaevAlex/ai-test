<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\StatusDesignRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusDesignDto;

use App\Services\ReferenceBooks\StatusDesignService;
use App\Repositories\ReferenceBooks\StatusDesignRepositoryInterface;

use App\Models\ReferenceBooks\StatusDesign;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class StatusDesignController extends Controller
{
    public function __construct(
        protected StatusDesignService $service,
        protected StatusDesignRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('statusDesigns_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(StatusDesignRequest $request): void
    {
        $this->authorize('statusDesigns_create');
        $this->repository->store(StatusDesignDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(StatusDesign $statusDesign, StatusDesignRequest $request): void
    {
        $this->authorize('statusDesigns_update');
        $this->repository->update($statusDesign, StatusDesignDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(StatusDesign $statusDesign): void
    {
        $this->authorize('statusDesigns_destroy');
        $this->service->destroy($statusDesign);
    }
}
