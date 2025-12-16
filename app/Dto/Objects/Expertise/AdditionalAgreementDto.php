<?php

declare(strict_types=1);

namespace App\Dto\Objects\Expertise;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class AdditionalAgreementDto extends Data
{
    public ?UploadedFile $file;
    public string $name;
    public string $type;
    public string $finalDate;
    public int $objectId;
}
