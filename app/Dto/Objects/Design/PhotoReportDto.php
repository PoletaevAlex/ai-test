<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class PhotoReportDto extends Data
{
    /**
     * @var array<int, UploadedFile>
     */
    public array $photos;
}
