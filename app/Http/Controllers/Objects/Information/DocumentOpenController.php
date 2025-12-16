<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Information;

use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Objects\Information\DocumentOpenDownloadFileRequest;
use App\Http\Requests\Objects\Information\DocumentOpenRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\DocumentOpenDto;

use App\Models\Objects\ObjectModel;
use App\Services\Objects\Information\DocumentOpenService;
use App\Repositories\Objects\Information\DocumentOpenRepositoryInterface;

use App\Models\Objects\Information\DocumentOpen;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentOpenController extends Controller
{
    public function __construct(
        protected DocumentOpenService $service,
        protected DocumentOpenRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseSearchRequest $request): JsonResponse
    {
        $this->authorize('documentOpen_read');
        return $this->service->datatable($objectModel, BaseSearchDto::from($request))->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, DocumentOpenRequest $request): void
    {
        $this->authorize('documentOpen_create');
        $this->service->store(DocumentOpenDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, DocumentOpen $documentOpen, DocumentOpenRequest $request): void
    {
        $this->authorize('documentOpen_update');
        $this->service->update($documentOpen, DocumentOpenDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, DocumentOpen $documentOpen): void
    {
        $this->authorize('documentOpen_destroy');
        $this->service->destroy($documentOpen);
    }

    public function downloadMultipleFiles(DocumentOpenDownloadFileRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }
}
