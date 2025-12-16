<?php

declare(strict_types=1);

namespace App\Dto\DataBanks;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Attributes\MapName;

#[MapName(SnakeCaseMapper::class)]
class TemplateFileStoreDto extends Data
{
    public ?int $documentTemplateId;
    public string $name;
    public ?UploadedFile $file;
}
