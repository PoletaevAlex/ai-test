<?php
declare(strict_types=1);

namespace App\Http\Controllers\DataBanks;

use App\Dto\BaseTableDto;
use App\Dto\ImportFileDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\DataBanks\SubcontractorRequest;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\SubcontractorDto;

use App\Http\Requests\ImportRequest;
use App\Services\DataBanks\SubcontractorService;
use App\Repositories\DataBanks\SubcontractorRepositoryInterface;

use App\Models\DataBanks\Subcontractor;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class SubcontractorController extends Controller
{
    public function __construct(
        protected SubcontractorService $service,
        protected SubcontractorRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('subcontractors_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(SubcontractorRequest $request): void
    {
        $this->authorize('subcontractors_create');
        $this->service->store(SubcontractorDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(Subcontractor $subcontractor, SubcontractorRequest $request): void
    {
        $this->authorize('subcontractors_update');
        $this->service->update($subcontractor, SubcontractorDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(Subcontractor $subcontractor): void
    {
        $this->authorize('subcontractors_destroy');
        $this->service->destroy($subcontractor);
    }

    public function import(ImportRequest $request): void
    {
        $this->service->import(ImportFileDto::from($request));
    }
}
