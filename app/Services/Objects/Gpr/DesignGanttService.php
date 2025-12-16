<?php

declare(strict_types=1);

namespace App\Services\Objects\Gpr;

use App\Dto\Objects\Gpr\GanttDateDto;
use App\Dto\Objects\Gpr\ResultGanttDto;
use App\Models\Objects\ObjectModel;

class DesignGanttService extends GanttService implements GanttInterface
{
    public function getListBar(ObjectModel $objectModel): ResultGanttDto
    {
        $result = parent::getListBar($objectModel);
        return ResultGanttDto::from([
            'gantt' => [
                [
                    'id' => -1,
                    'name' => __('validation/objects.design_doc_cost'),
                    'cost' => $objectModel->design_doc_cost,
                    'children' => $result->gantt
                ]
            ],
            'startDate' => $result->startDate,
            'endDate' => $result->endDate
        ]);
    }

    public function saveDate(ObjectModel $objectModel, int $id, GanttDateDto $dto): void
    {
        if ($id < 0) {
            $objectModel->design_doc_cost = $dto->cost;
            $objectModel->save();
            return;
        }
        $this->repository->saveDate($id, $dto);
    }
}
