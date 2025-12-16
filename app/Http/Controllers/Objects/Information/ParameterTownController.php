<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Information;

use App\Dto\Objects\Information\ParameterTownFileDto;
use App\Http\Requests\Objects\Information\ParameterDownloadFileRequest;
use App\Http\Requests\Objects\Information\ParameterTownRequest;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Information\ParameterTownService;
use App\Repositories\Objects\Information\ParameterTownRepositoryInterface;
use App\Models\Objects\Information\ParameterTown;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ParameterTownController extends Controller
{
    public function __construct(
        protected ParameterTownService $service,
        protected ParameterTownRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel): JsonResponse
    {
        $this->authorize('parameterTown_read');
        return $this->service->datatable($objectModel)->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, ParameterTownRequest $request): void
    {
        $this->authorize('parameterTown_create');
        $this->service->store($objectModel, ParameterTownFileDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }


    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, ParameterTown $parameterTown): void
    {
        $this->authorize('parameterTown_destroy');
        $this->service->destroy($parameterTown);
    }

    public function downloadMultipleFiles(ParameterDownloadFileRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }
}
