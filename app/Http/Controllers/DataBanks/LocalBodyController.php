<?php
declare(strict_types=1);

namespace App\Http\Controllers\DataBanks;

use App\Dto\BaseTableDto;
use App\Dto\ImportFileDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\DataBanks\LocalBodyRequest;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\LocalBodyDto;

use App\Http\Requests\ImportRequest;
use App\Services\DataBanks\LocalBodyService;
use App\Repositories\DataBanks\LocalBodyRepositoryInterface;

use App\Models\DataBanks\LocalBody;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class LocalBodyController extends Controller
{
    public function __construct(
        protected LocalBodyService $service,
        protected LocalBodyRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('localBodies_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(LocalBodyRequest $request): void
    {
        $this->authorize('localBodies_create');
        $this->service->store(LocalBodyDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(LocalBody $localBody, LocalBodyRequest $request): void
    {
        $this->authorize('localBodies_update');
        $this->service->update($localBody, LocalBodyDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(LocalBody $localBody): void
    {
        $this->authorize('localBodies_destroy');
        $this->service->destroy($localBody);
    }

    public function import(ImportRequest $request): void
    {
        $this->service->import(ImportFileDto::from($request));
    }
}
