<?php

namespace App\Repositories\Objects\Gpr;

use App\Dto\Objects\Gpr\GanttDateDto;
use App\Models\Objects\ObjectModel;

interface GanttRepositoryInterface
{
    public function getSection(ObjectModel $objectModel);

    public function getListBar(ObjectModel $objectModel);

    public function saveDate(int $id, GanttDateDto $dto): void;
}
