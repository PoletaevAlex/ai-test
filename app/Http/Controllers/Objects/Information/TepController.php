<?php

namespace App\Http\Controllers\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\TepReferenceBooks\TepReferenceBookDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\TepReferenceBooks\TepReferenceBookRequest;
use App\Models\Objects\Information\TepObject;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\TepObjectRepositoryInterface;
use App\Services\Objects\Information\TepService;
use Illuminate\Http\JsonResponse;

class TepController extends Controller
{
    public function __construct(
        protected TepService $service,
        protected TepObjectRepositoryInterface $repository
    )
    {}

    public function datatable(ObjectModel $objectModel, BaseTableRequest $request): JsonResponse
    {
        $this->authorize('tep_read');
        return $this->service->datatable($objectModel, BaseTableDto::from($request))->toJson();
    }

    public function store(ObjectModel $objectModel, TepReferenceBookRequest $request): void
    {
        $this->authorize('tep_create');
        $this->service->store($objectModel, TepReferenceBookDto::from($request->validated()));
    }

    public function update(ObjectModel $objectModel, TepObject $tepObject, TepReferenceBookRequest $request): void
    {
        $this->authorize('tep_update');
        $this->repository->update($tepObject, TepReferenceBookDto::from($request->validated()));
    }

    public function deleteParameter(ObjectModel $objectModel, TepObject $tepObject, int $parameterId): void
    {
        $this->authorize('tep_destroy');
        $this->service->deleteParameter($tepObject, $parameterId);
    }
}
