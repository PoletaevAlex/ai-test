<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Expertise;

use App\Http\Requests\Objects\Expertise\ExpertiseInfoRequest;

use App\Dto\Objects\Expertise\ExpertiseInfoDto;
use App\Facades\GenerateDocumentFacade;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Expertise\ExpertiseInfoService;
use App\Repositories\Objects\Expertise\ExpertiseInfoRepositoryInterface;

use App\Http\Controllers\Controller;
use App\Models\DocumentTemplates\DocumentTemplate;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExpertiseInfoController extends Controller
{
    public function __construct(
        protected ExpertiseInfoService $service,
        protected ExpertiseInfoRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function save(ObjectModel $objectModel, ExpertiseInfoRequest $request): JsonResponse
    {
        $this->authorize('expertise_update');
        $this->service->save(ExpertiseInfoDto::from($request->validated()), $objectModel);
        return response()->json($this->repository->getByObjectId($objectModel));
    }

    public function show(ObjectModel $objectModel): JsonResponse
    {
        $this->authorize('expertise_read');
        return response()->json($this->repository->getByObjectId($objectModel));
    }

    public function deleteFile(ObjectModel $objectModel): void
    {
        $this->authorize('expertise_update');
        $this->service->deleteFile($objectModel);
    }

    public function generateFile(ObjectModel $objectModel, DocumentTemplate $documentTemplate): BinaryFileResponse
    {
        return $this->service->generateFile($objectModel, $documentTemplate);
    }
}
