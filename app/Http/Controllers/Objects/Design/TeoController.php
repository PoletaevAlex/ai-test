<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Design;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Design\TeoDto;
use App\Dto\Objects\Design\TeoReminderDto;
use App\Dto\Objects\Design\TeoStatusDto;
use App\Models\Objects\ObjectModel;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\Objects\Design\TeoDownloadFileRequest;
use App\Http\Requests\Objects\Design\TeoReminderRequest;
use App\Http\Requests\Objects\Design\TeoRequest;
use App\Http\Requests\Objects\Design\TeoStatusRequest;
use App\Models\Objects\Design\Teo;
use App\Repositories\Objects\Design\TeoRepositoryInterface;
use App\Repositories\Users\UserRepositoryInterface;
use App\Services\Objects\Design\TeoService;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TeoController extends Controller
{
    public function __construct(
        protected TeoService $service,
        protected TeoRepositoryInterface $repository,
        protected UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseTableRequest $request): JsonResponse
    {
        $this->authorize('teo_read');
        return $this->service->datatable($objectModel, BaseTableDto::from($request))->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, TeoRequest $request): void
    {
        $this->authorize('teo_create');
        $this->service->store(TeoDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function updateStatus(ObjectModel $objectModel, Teo $teo, TeoStatusRequest $request): void
    {
        $this->authorize('teo_update');
        $this->service->updateStatus($teo, dto: TeoStatusDto::from(
            $request->validated()
        ));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function destroy(ObjectModel $objectModel, Teo $teo): void
    {
        $this->authorize('teo_destroy');
        $this->service->destroy($teo);
    }

    public function downloadMultipleFiles(TeoDownloadFileRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function updateUserReminder(ObjectModel $objectModel, TeoReminderRequest $request): void
    {
        $this->authorize('teo_read');
        $this->userRepository->updateTeoReminder(
            Auth::user(),
            TeoReminderDto::from(array_merge($request->validated(), ['object_id' => $objectModel->id]))
        );
    }
}
