<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use App\Enums\Objects\Design\TeoStatusEnum;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class TeoDto extends Data
{
    public UploadedFile $file;
    public string $deadline;
    public int $objectId;
}
