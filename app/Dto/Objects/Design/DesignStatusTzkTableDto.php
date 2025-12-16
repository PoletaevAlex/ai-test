<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use App\Dto\PeriodDto;
use App\Enums\Objects\Design\StatusCompletedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]

class DesignStatusTzkTableDto extends Data
{
    #[MapInputName("search.value")]
    public ?string $search;
    public ?int $statusTzkId;
    #[MapInputName("period")]
    public ?PeriodDto $periodDto;
    public ?StatusCompletedEnum $statusComplete;
}
