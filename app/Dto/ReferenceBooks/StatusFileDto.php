<?php

declare(strict_types=1);

namespace App\Dto\ReferenceBooks;

use Spatie\LaravelData\Data;

class StatusFileDto extends Data
{
    public string $name;
    public string $color;
}
