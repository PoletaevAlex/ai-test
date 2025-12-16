<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\ExpertDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Objects\Expertise\ExpertRequest;
use App\Models\Objects\Expertise\Expert;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Expertise\ExpertRepositoryInterface;
use Illuminate\Http\JsonResponse;

class ExpertController extends Controller
{
    public function __construct(
        protected ExpertRepositoryInterface $repository
    ) {
    }

    public function search(ObjectModel $objectModel, BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search($objectModel, BaseSearchDto::from($request->validated())));
    }

    public function list(ObjectModel $objectModel): JsonResponse
    {
        $this->authorize('expertise_read');
        return response()->json($this->repository->list($objectModel));
    }

    public function store(ObjectModel $objectModel, ExpertRequest $request): JsonResponse
    {
        $this->authorize('expertise_create');
        return response()->json($this->repository->store(ExpertDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        )));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, Expert $expert, ExpertRequest $request): JsonResponse
    {
        $this->authorize('expertise_update');
        return response()->json($this->repository->update($expert, (ExpertDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ))));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, Expert $expert): void
    {
        $this->authorize('expertise_destroy');
        $this->repository->destroy($expert);
    }
}
