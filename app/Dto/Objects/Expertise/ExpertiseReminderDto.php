<?php

declare(strict_types=1);

namespace App\Dto\Objects\Expertise;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ExpertiseReminderDto extends Data
{
    public array $expertiseFileIds;
    public string $dateClose;
    public int $notificationDays;
    public int $objectId;
}
