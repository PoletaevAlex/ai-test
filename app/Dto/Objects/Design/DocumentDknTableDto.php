<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use App\Dto\PeriodDto;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class DocumentDknTableDto extends Data
{
    #[MapInputName("search.value")]
    public ?string $search;
    public ?string $status;
    #[MapInputName("period")]
    public ?PeriodDto $periodDto;
    public ?string $remark;
    public ?string $statusCompleted;
}
