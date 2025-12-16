<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Information;

use App\Http\Requests\Objects\DesignDocumentationRequest;

use App\Dto\Objects\Information\DesignDocumentationDto;

use App\Models\Objects\DataTemplate;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\DesignDocumentationRepositoryInterface;

use App\Models\Objects\DesignDocumentation;

use App\Services\Objects\Information\DesignDocumentService;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class DesignDocumentationController extends Controller
{
    public function __construct(
        protected DesignDocumentationRepositoryInterface $repository,
        protected DesignDocumentService $service
    )
    {}

    public function list(ObjectModel $objectModel): JsonResponse
    {
        $this->authorize('designDocumentation_read');
        return response()->json($this->repository->list($objectModel));
    }

    public function store(ObjectModel $objectModel, DesignDocumentationRequest $request): JsonResponse
    {
        $this->authorize('designDocumentation_create');
        return response()->json($this->repository->store(DesignDocumentationDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        )));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, DesignDocumentation $designDocumentation, DesignDocumentationRequest $request): void
    {
        $this->authorize('designDocumentation_update');
        $this->repository->update($designDocumentation, (DesignDocumentationDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        )));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, DesignDocumentation $designDocumentation): void
    {
        $this->authorize('designDocumentation_destroy');
        $this->repository->destroy($designDocumentation);
    }

    public function insertTemplate(ObjectModel $objectModel, DataTemplate $dataTemplate): void
    {
        $this->service->insertTemplate($objectModel, $dataTemplate);
    }
}
