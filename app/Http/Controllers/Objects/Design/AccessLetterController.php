<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Design;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Design\AccessLetterDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\Objects\Design\AccessLetterDownloadFileRequest;
use App\Http\Requests\Objects\Design\AccessLetterRequest;
use App\Models\Objects\Design\AccessLetter;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Design\AccessLetterRepositoryInterface;
use App\Services\Objects\Design\AccessLetterService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AccessLetterController extends Controller
{
    public function __construct(
        protected AccessLetterService $service,
        protected AccessLetterRepositoryInterface $repository
    ) {
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseTableRequest $request): JsonResponse
    {
        $this->authorize('accessLetter_read');
        return $this->service->datatable($objectModel, BaseTableDto::from($request))->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, AccessLetterRequest $request): void
    {
        $this->authorize('accessLetter_create');
        $this->service->store(AccessLetterDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, AccessLetter $accessLetter): void
    {
        $this->authorize('accessLetter_destroy');
        $this->service->destroy($accessLetter);
    }

    public function downloadMultipleFiles(AccessLetterDownloadFileRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }
}
