<?php

declare(strict_types=1);

namespace App\Dto\Objects\Gpr;

use Spatie\LaravelData\Data;

class ResultGanttDto extends Data
{
    public array $gantt;
    public string $startDate;
    public string $endDate;
}
