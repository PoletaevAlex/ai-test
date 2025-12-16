<?php

declare(strict_types=1);

namespace App\Dto\Users;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class FileStoreDto extends Data
{
    public int $sectionId;
    public string $name;
    public ?UploadedFile $file;
}
