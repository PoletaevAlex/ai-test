<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\SystemRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\SystemDto;

use App\Services\ReferenceBooks\SystemService;
use App\Repositories\ReferenceBooks\SystemRepositoryInterface;

use App\Models\ReferenceBooks\System;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class SystemController extends Controller
{
    public function __construct(
        protected SystemService $service,
        protected SystemRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('systems_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(SystemRequest $request): void
    {
        $this->authorize('systems_create');
        $this->repository->store(SystemDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(System $system, SystemRequest $request): void
    {
        $this->authorize('systems_update');
        $this->repository->update($system, SystemDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(System $system): void
    {
        $this->authorize('systems_destroy');
        $this->service->destroy($system);
    }
}
