<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\DocumentTypeRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\DocumentTypeDto;

use App\Services\ReferenceBooks\DocumentTypeService;
use App\Repositories\ReferenceBooks\DocumentTypeRepositoryInterface;

use App\Models\ReferenceBooks\DocumentType;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class DocumentTypeController extends Controller
{
    public function __construct(
        protected DocumentTypeService $service,
        protected DocumentTypeRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('documentTypes_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(DocumentTypeRequest $request): void
    {
        $this->authorize('documentTypes_create');
        $this->repository->store(DocumentTypeDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(DocumentType $documentType, DocumentTypeRequest $request): void
    {
        $this->authorize('documentTypes_update');
        $this->repository->update($documentType, DocumentTypeDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(DocumentType $documentType): void
    {
        $this->authorize('documentTypes_destroy');
        $this->service->destroy($documentType);
    }
}
