<?php

namespace App\Http\Controllers\Objects\Information\Gpr;

use App\Dto\Objects\Gpr\GanttDateDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\Objects\Information\Gpr\GanttDateRequest;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Gpr\GanttInterface;
use Illuminate\Http\JsonResponse;

class GanttController extends Controller
{
    public function __construct(
        protected GanttInterface $service
    )
    {}

    public function listSection(ObjectModel $objectModel, string $type): JsonResponse
    {
        return response()->json($this->service->getSection($objectModel));
    }

    public function listBar(ObjectModel $objectModel, string $type): JsonResponse
    {
        return response()->json($this->service->getListBar($objectModel)->toArray());
    }

    public function saveDate(ObjectModel $objectModel, string $type, int $id, GanttDateRequest $request): void
    {
        $this->service->saveDate($objectModel, $id, GanttDateDto::from($request->validated()));
    }
}
