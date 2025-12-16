<?php

declare(strict_types=1);

namespace App\Dto\Files;

use Spatie\LaravelData\Data;

class FileDiskDto extends Data
{
    public string $disk;

    public string $path;
}
