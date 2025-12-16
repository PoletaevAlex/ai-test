<?php

declare(strict_types=1);

namespace App\Dto\Users;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class SaveFileDto extends Data
{
    public int $id;
    public string $name;
    public string $path;
    public string $originalName;
    public string $extension;
    public string $mimeType;
    public int $sizeKb;
    public string $date;
}
