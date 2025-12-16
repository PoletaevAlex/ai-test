<?php
declare(strict_types=1);

namespace App\Http\Controllers\DocumentTemplates;

use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\DocumentTemplates\DocumentTemplateTableRequest;
use App\Http\Requests\DocumentTemplates\DocumentTemplateRequest;

use App\Dto\BaseSearchDto;
use App\Dto\DocumentTemplates\DocumentTemplateTableDto;
use App\Dto\DocumentTemplates\DocumentTemplateDto;

use App\Http\Requests\DocumentTemplates\DownloadFileRequest;
use App\Services\DocumentTemplates\DocumentTemplateService;
use App\Repositories\DocumentTemplates\DocumentTemplateRepositoryInterface;

use App\Models\DocumentTemplates\DocumentTemplate;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentTemplateController extends Controller
{
    public function __construct(
        protected DocumentTemplateService $service,
        protected DocumentTemplateRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(DocumentTemplateTableRequest $request): JsonResponse
    {
        $this->authorize('documentTemplates_read');
        return $this->service->datatable(DocumentTemplateTableDto::from($request->validated()))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(DocumentTemplateRequest $request): void
    {
        $this->authorize('documentTemplates_create');
        $this->service->store(DocumentTemplateDto::from($request->validated()));
    }

    public function edit(DocumentTemplate $documentTemplate): JsonResponse
    {
        return response()->json($this->service->edit($documentTemplate));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(DocumentTemplate $documentTemplate, DocumentTemplateRequest $request): void
    {
        $this->authorize('documentTemplates_update');
        $this->service->update($documentTemplate, DocumentTemplateDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(DocumentTemplate $documentTemplate): void
    {
        $this->authorize('documentTemplates_destroy');
        $this->service->destroy($documentTemplate);
    }

    public function downloadMultipleFiles(DownloadFileRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }

    public function getPlaceholders(): JsonResponse
    {
        return response()->json($this->service->getPlaceholders());
    }
}
