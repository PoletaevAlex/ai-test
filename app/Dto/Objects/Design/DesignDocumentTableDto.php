<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use App\Dto\PeriodDto;
use App\Enums\Objects\Design\StatusCompletedEnum;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class DesignDocumentTableDto extends Data
{
    #[MapInputName("search.value")]
    public ?string $search;
    public ?int $statusDesignId;
    #[MapInputName("period")]
    public ?PeriodDto $periodDto;
    public ?StatusCompletedEnum $statusCompleted;
    public int $categoryFolderId;
}
