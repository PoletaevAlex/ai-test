<?php

declare(strict_types=1);

namespace App\Dto\Notifications;

use App\Dto\PeriodDto;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class NotificationTableDto extends Data
{
    #[MapInputName("search.value")]
    public ?string $search;
    #[MapInputName("period")]
    public PeriodDto $period;
}
