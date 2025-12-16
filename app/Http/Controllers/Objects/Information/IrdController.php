<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Information\SaveFileDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\Objects\AuctionDocuments\UploadFileRequest;
use App\Http\Requests\Objects\Information\DownloadIrdRequest;
use App\Http\Requests\Objects\Information\IrdRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\IrdDto;

use App\Models\Objects\ObjectModel;
use App\Services\Objects\Information\IrdService;
use App\Repositories\Objects\Information\IrdRepositoryInterface;

use App\Models\Objects\Information\Ird;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class IrdController extends Controller
{
    public function __construct(
        protected IrdService $service,
        protected IrdRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseTableRequest $request): JsonResponse
    {
        $this->authorize('ird_read');
        return $this->service->datatable($objectModel, BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, IrdRequest $request): void
    {
        $this->authorize('ird_create');
        $this->service->store(IrdDto::from(array_merge($request->validated(), ['object_id' => $objectModel->id])));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, Ird $ird, IrdRequest $request): void
    {
        $this->authorize('ird_update');
        $this->service->update($ird, IrdDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, Ird $ird): void
    {
        $this->authorize('ird_destroy');
        $this->service->destroy($ird);
    }

    public function uploadFile(ObjectModel $objectModel, Ird $ird, UploadFileRequest $request): void
    {
        $this->service->saveFile($ird, SaveFileDto::from($request));
    }

    public function downloadMultipleFiles(DownloadIrdRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }
}
