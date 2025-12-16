<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Design;

use App\Dto\Objects\Design\PhotoReportDto;
use App\Dto\PaginateDto;
use App\Models\Objects\ObjectModel;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Objects\Design\PhotoReportIndexRequest;
use App\Http\Requests\Objects\Design\PhotoReportRequest;
use App\Models\Objects\Design\PhotoReport;
use App\Repositories\Objects\Design\PhotoReportRepositoryInterface;
use App\Services\Objects\Design\PhotoReportService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PhotoReportController extends Controller
{
    public function __construct(
        protected PhotoReportRepositoryInterface $repository,
        protected PhotoReportService $service
    ) {
    }

    public function getPhotos(ObjectModel $objectModel, PhotoReportIndexRequest $request): JsonResponse
    {
        $this->authorize('designStatusTzk_read');
        return response()->json(
            $this->repository->getPhotos(
                $objectModel,
                PaginateDto::from($request->validated())
            )
        );
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, PhotoReportRequest $request): void
    {
        $this->authorize('designStatusTzk_create');
        $this->service->store($objectModel, PhotoReportDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, PhotoReport $photoReport): void
    {
        $this->authorize('designStatusTzk_destroy');
        $this->service->destroy($photoReport);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function dowloadAll(ObjectModel $objectModel): BinaryFileResponse
    {
        $this->authorize('designStatusTzk_read');
        return response()->download($this->service->generateZip($objectModel))
            ->deleteFileAfterSend(true);
    }

}
