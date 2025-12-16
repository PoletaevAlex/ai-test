<?php
declare(strict_types=1);

namespace App\Http\Controllers\TepReferenceBooks;

use App\Dto\ImportFileDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\TepReferenceBooks\TepReferenceBookRequest;

use App\Dto\BaseSearchDto;
use App\Dto\BaseTableDto;
use App\Dto\TepReferenceBooks\TepReferenceBookDto;

use App\Services\TepReferenceBooks\TepReferenceBookService;
use App\Repositories\TepReferenceBooks\TepReferenceBookRepositoryInterface;

use App\Models\TepReferenceBooks\TepReferenceBook;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ImportRequest;

class TepReferenceBookController extends Controller
{
    public function __construct(
        protected TepReferenceBookService $service,
        protected TepReferenceBookRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('tepReferenceBooks_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(TepReferenceBookRequest $request): void
    {
        $this->authorize('tepReferenceBooks_create');
        $this->repository->insert(TepReferenceBookDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(TepReferenceBook $tepReferenceBook, TepReferenceBookRequest $request): void
    {
        $this->authorize('tepReferenceBooks_update');
        $this->service->update($tepReferenceBook, TepReferenceBookDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(TepReferenceBook $tepReferenceBook): void
    {
        $this->authorize('tepReferenceBooks_destroy');
        $this->service->destroy($tepReferenceBook);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function deleteParameter(TepReferenceBook $tepReferenceBook, int $parameterId): void
    {
        $this->authorize('tepReferenceBooks_destroy');
        $this->service->deleteParameter($tepReferenceBook, $parameterId);
    }

    public function import(ImportRequest $request): void
    {
        $this->service->import(ImportFileDto::from($request));
    }
}
