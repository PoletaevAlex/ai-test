<?php

declare(strict_types=1);

namespace App\Dto\DataBanks;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Data;

class FileStoreDto extends Data
{
    public string $name;
    public ?UploadedFile $file;
}
