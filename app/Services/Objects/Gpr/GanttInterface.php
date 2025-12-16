<?php

declare(strict_types=1);

namespace App\Services\Objects\Gpr;

use App\Dto\Objects\Gpr\GanttDateDto;
use App\Dto\Objects\Gpr\ResultGanttDto;
use App\Models\Objects\ObjectModel;

interface GanttInterface
{
    public function saveDate(ObjectModel $objectModel, int $id, GanttDateDto $dto): void;

    public function getSection(ObjectModel $objectModel): array;

    public function getListBar(ObjectModel $objectModel): ResultGanttDto;
}
