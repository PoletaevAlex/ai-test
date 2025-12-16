<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\Objects\AuctionDocuments\AuctionDocumentRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\AuctionDocumentDto;

use App\Http\Requests\Objects\AuctionDocuments\DownloadFileRequest;
use App\Http\Requests\Objects\AuctionDocuments\UploadFileRequest;
use App\Models\Objects\DataTemplate;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\AuctionDocuments\AuctionDocumentService;
use App\Repositories\Objects\Information\AuctionDocumentRepositoryInterface;

use App\Models\Objects\AuctionDocuments\AuctionDocument;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AuctionDocumentController extends Controller
{
    public function __construct(
        protected AuctionDocumentService $service,
        protected AuctionDocumentRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseTableRequest $request): JsonResponse
    {
        $this->authorize('auctionDocument_read');
        return $this->service->datatable($objectModel, BaseTableDto::from($request))->toJson();
    }

    public function create(ObjectModel $objectModel): JsonResponse
    {
        return response()->json($this->repository->getAllName($objectModel));
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, AuctionDocumentRequest $request): void
    {
        $this->authorize('auctionDocument_create');
        $this->service->save(AuctionDocumentDto::from(array_merge($request->validated()), ['object_id' => $objectModel->id]));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, AuctionDocument $auctionDocument, AuctionDocumentRequest $request): void
    {
        $this->authorize('auctionDocument_update');
        $this->service->update($auctionDocument, AuctionDocumentDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel,AuctionDocument $auctionDocument): void
    {
        $this->authorize('auctionDocument_destroy');
        $this->service->destroy($auctionDocument);
    }

    public function uploadFile(ObjectModel $objectModel, AuctionDocument $auctionDocument, UploadFileRequest $request): void
    {
        $this->service->saveFile($auctionDocument, SaveFileDto::from($request));
    }

    public function insertTemplate(ObjectModel $objectModel, DataTemplate $dataTemplate)
    {
        $this->service->insertTemplate($objectModel, $dataTemplate);
    }

    public function downloadMultipleFiles(DownloadFileRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }
}
