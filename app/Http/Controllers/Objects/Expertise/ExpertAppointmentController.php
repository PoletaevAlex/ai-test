<?php

namespace App\Http\Controllers\Objects\Expertise;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Expertise\ExpertAppointmentDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\Objects\Expertise\ExpertAppointmentRequest;
use App\Models\Objects\Expertise\ExpertAppointment;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Expertise\ExpertAppointmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpertAppointmentController extends Controller
{
    public function __construct(
        protected ExpertAppointmentService $service
    ) {
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseTableRequest $request): JsonResponse
    {
        $this->authorize('expertiseFile_read');
        return $this->service->datatable($objectModel, BaseTableDto::from($request))->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, ExpertAppointmentRequest $request): void
    {
        $this->authorize('expertiseFile_create');
        $this->service->store(ExpertAppointmentDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, ExpertAppointment $expertAppointment): void
    {
        $this->authorize('expertiseFile_update');
        $this->service->destroy($expertAppointment);
    }
}
