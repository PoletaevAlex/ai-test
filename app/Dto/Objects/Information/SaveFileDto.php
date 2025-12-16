<?php

declare(strict_types=1);

namespace App\Dto\Objects\Information;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class SaveFileDto extends Data
{
    public UploadedFile $file;
}
