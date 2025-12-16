<?php

declare(strict_types=1);

namespace App\Dto\Users;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class FormationDataFileDto extends Data
{
    public UploadedFile $file;
    public int $id;
    public string $name;
    public string $path;
    public string $fullPath;
    public string $date;
}
