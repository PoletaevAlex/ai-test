<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\StatusTzkRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusTzkDto;

use App\Services\ReferenceBooks\StatusTzkService;
use App\Repositories\ReferenceBooks\StatusTzkRepositoryInterface;

use App\Models\ReferenceBooks\StatusTzk;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class StatusTzkController extends Controller
{
    public function __construct(
        protected StatusTzkService $service,
        protected StatusTzkRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('statusTzk_read');
        return $this->service->datatable(BaseTableDto::from($request->validated()))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(StatusTzkRequest $request): void
    {
        $this->authorize('statusTzk_create');
        $this->repository->store(StatusTzkDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(StatusTzk $statusTzk, StatusTzkRequest $request): void
    {
        $this->authorize('statusTzk_update');
        $this->repository->update($statusTzk, StatusTzkDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(StatusTzk $statusTzk): void
    {
        $this->authorize('statusTzk_destroy');
        $this->service->destroy($statusTzk);
    }
}
