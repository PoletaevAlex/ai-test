<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class AccessLetterDto extends Data
{
    public int $documentTemplateId;
    public string $fio;
    public string $passportSeries;
    public int $objectId;
}
