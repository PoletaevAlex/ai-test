<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\ObstructingFactorRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\ObstructingFactorDto;

use App\Services\ReferenceBooks\ObstructingFactorService;
use App\Repositories\ReferenceBooks\ObstructingFactorRepositoryInterface;

use App\Models\ReferenceBooks\ObstructingFactor;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ObstructingFactorController extends Controller
{
    public function __construct(
        protected ObstructingFactorService $service,
        protected ObstructingFactorRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('obstructingFactors_read');
        return $this->service->datatable(BaseTableDto::from($request->validated()))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObstructingFactorRequest $request): void
    {
        $this->authorize('obstructingFactors_create');
        $this->repository->store(ObstructingFactorDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObstructingFactor $obstructingFactor, ObstructingFactorRequest $request): void
    {
        $this->authorize('obstructingFactors_create');
        $this->repository->update($obstructingFactor, ObstructingFactorDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObstructingFactor $obstructingFactor): void
    {
        $this->authorize('obstructingFactors_destroy');
        $this->service->destroy($obstructingFactor);
    }
}
