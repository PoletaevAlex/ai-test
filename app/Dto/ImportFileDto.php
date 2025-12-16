<?php

declare(strict_types=1);

namespace App\Dto;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class ImportFileDto extends Data
{
    public UploadedFile $file;
}
