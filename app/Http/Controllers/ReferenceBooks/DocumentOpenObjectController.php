<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\DocumentOpenObjectRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\DocumentOpenObjectDto;

use App\Services\ReferenceBooks\DocumentOpenObjectService;
use App\Repositories\ReferenceBooks\DocumentOpenObjectRepositoryInterface;

use App\Models\ReferenceBooks\DocumentOpenObject;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class DocumentOpenObjectController extends Controller
{
    public function __construct(
        protected DocumentOpenObjectService $service,
        protected DocumentOpenObjectRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('documentOpenObjects_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(DocumentOpenObjectRequest $request): void
    {
        $this->authorize('documentOpenObjects_create');
        $this->repository->store(DocumentOpenObjectDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(DocumentOpenObject $documentOpenObject, DocumentOpenObjectRequest $request): void
    {
        $this->authorize('documentOpenObjects_update');
        $this->repository->update($documentOpenObject, DocumentOpenObjectDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(DocumentOpenObject $documentOpenObject): void
    {
        $this->authorize('documentOpenObjects_destroy');
        $this->service->destroy($documentOpenObject);
    }
}
