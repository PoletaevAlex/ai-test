<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\StatusFileRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusFileDto;

use App\Services\ReferenceBooks\StatusFileService;
use App\Repositories\ReferenceBooks\StatusFileRepositoryInterface;

use App\Models\ReferenceBooks\StatusFile;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class StatusFileController extends Controller
{
    public function __construct(
        protected StatusFileService $service,
        protected StatusFileRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('statusFiles_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(StatusFileRequest $request): void
    {
        $this->authorize('statusFiles_create');
        $this->repository->store(StatusFileDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(StatusFile $statusFile, StatusFileRequest $request): void
    {
        $this->authorize('statusFiles_update');
        $this->repository->update($statusFile, StatusFileDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(StatusFile $statusFile): void
    {
        $this->authorize('statusFiles_destroy');
        $this->service->destroy($statusFile);
    }
}
