<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\AdditionalAgreementDto;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Objects\Expertise\AdditionalAgreementDownloadFileRequest;
use App\Http\Requests\Objects\Expertise\AdditionalAgreementRequest;
use App\Models\Objects\Expertise\AdditionalAgreement;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Expertise\AdditionalAgreementService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdditionalAgreementController extends Controller
{
    public function __construct(
        protected AdditionalAgreementService $service
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseSearchRequest $request): JsonResponse
    {
        $this->authorize('expertise_read');
        return $this->service->datatable($objectModel, BaseSearchDto::from($request))->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, AdditionalAgreementRequest $request): void
    {
        $this->authorize('expertise_create');
        $this->service->store(AdditionalAgreementDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, AdditionalAgreement $additionalAgreement, AdditionalAgreementRequest $request): void
    {
        $this->authorize('expertise_update');
        $this->service->update($additionalAgreement, AdditionalAgreementDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, AdditionalAgreement $additionalAgreement): void
    {
        $this->authorize('expertise_destroy');
        $this->service->destroy($additionalAgreement);
    }

    public function downloadMultipleFiles(AdditionalAgreementDownloadFileRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }
}
