<?php

declare(strict_types=1);

namespace App\Dto\Files;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class GeneratedFileDto extends Data
{
    public string $name;
    public string $path;
    public UploadedFile $generatedFile;
    public ?string $customName = null;
}
