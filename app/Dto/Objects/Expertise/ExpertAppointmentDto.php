<?php

declare(strict_types=1);

namespace  App\Dto\Objects\Expertise;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ExpertAppointmentDto extends Data
{
    public int $expertId;
    public string $appointmentDate;
    public int $objectId;
}
