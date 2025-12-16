<?php

declare(strict_types=1);

namespace App\Dto\Files;

use Spatie\LaravelData\Data;

class FileInfoDto extends Data
{
    public string $name;

    public string $path;
}
