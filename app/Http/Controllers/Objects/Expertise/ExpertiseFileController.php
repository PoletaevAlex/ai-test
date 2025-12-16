<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Expertise;

use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Objects\Expertise\ExpertiseFileTableRequest;
use App\Http\Requests\Objects\Expertise\ExpertiseFileRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\UpdateFromTableDto;
use App\Dto\Objects\Expertise\ExpertiseFileTableDto;
use App\Dto\Objects\Expertise\ExpertiseFileDto;
use App\Dto\Objects\Expertise\ExpertiseReminderDto;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Expertise\ExpertiseFileService;
use App\Repositories\Objects\Expertise\ExpertiseFileRepositoryInterface;

use App\Models\Objects\Expertise\ExpertiseFile;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Objects\Design\UpdateFromTableRequest;
use App\Http\Requests\Objects\Expertise\ExpertiseDateCloseRequest;
use App\Http\Requests\Objects\Expertise\ExpertiseDownloadFileRequest;
use App\Repositories\Users\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class ExpertiseFileController extends Controller
{
    public function __construct(
        protected ExpertiseFileService $service,
        protected ExpertiseFileRepositoryInterface $repository,
        protected UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ExpertiseFileTableRequest $request, ObjectModel $objectModel): JsonResponse
    {
        $this->authorize('expertiseFile_read');
        return $this->service->datatable(ExpertiseFileTableDto::from(
            array_merge(
                $request->toArray(),
                ['object_id' => $objectModel->id]
            )
        ))->toJson();
    }


    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ExpertiseFileRequest $request, ObjectModel $objectModel): void
    {
        $this->authorize('expertiseFile_create');
        $this->service->store(
            ExpertiseFileDto::from(array_merge($request->validated(), ['object_id' => $objectModel->id]))
        );
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, ExpertiseFile $expertiseFile, ExpertiseFileRequest $request): void
    {
        $this->authorize('expertiseFile_update');
        $this->service->update($expertiseFile, ExpertiseFileDto::from(array_merge($request->validated(), ['object_id' => $objectModel->id])));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function updateFromTable(ObjectModel $objectModel, ExpertiseFile $expertiseFile, UpdateFromTableRequest $request): void
    {
        $this->authorize('expertiseFile_update');
        $this->service->updateFromTable($expertiseFile, UpdateFromTableDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function updateDateClose(ObjectModel $objectModel, ExpertiseDateCloseRequest $request): void
    {
        $this->authorize('expertiseFile_update');
        $this->service->updateDateClose(ExpertiseReminderDto::from(array_merge($request->validated(), ['object_id' => $objectModel->id])));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function getExpertiseNotificationDays(ObjectModel $objectModel)
    {
        $this->authorize('expertiseFile_read');
        $days = $this->userRepository->getExpertiseDeadline(Auth::user(), $objectModel);
        return response()->json([
            'notification_days' => $days
        ]);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, ExpertiseFile $expertiseFile): void
    {
        $this->authorize('expertiseFile_destroy');
        $this->service->destroy($expertiseFile);
    }

    public function downloadMultipleFiles(ObjectModel $objectModel, ExpertiseDownloadFileRequest $request)
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }
}
