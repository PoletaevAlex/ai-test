<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\LinkPortalRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\LinkPortalDto;

use App\Services\ReferenceBooks\LinkPortalService;
use App\Repositories\ReferenceBooks\LinkPortalRepositoryInterface;

use App\Models\ReferenceBooks\LinkPortal;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class LinkPortalController extends Controller
{
    public function __construct(
        protected LinkPortalService $service,
        protected LinkPortalRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('linkPortals_read');
        return $this->service->datatable(BaseTableDto::from($request->validated()))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(LinkPortalRequest $request): void
    {
        $this->authorize('linkPortals_create');
        $this->repository->store(LinkPortalDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(LinkPortal $linkPortal, LinkPortalRequest $request): void
    {
        $this->authorize('linkPortals_update');
        $this->repository->update($linkPortal, LinkPortalDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(LinkPortal $linkPortal): void
    {
        $this->authorize('linkPortals_destroy');
        $this->service->destroy($linkPortal);
    }
}
