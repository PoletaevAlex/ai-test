<?php

declare(strict_types=1);

namespace App\Dto\ReferenceBooks;

use Spatie\LaravelData\Data;

class CipherDto extends Data
{
    public string $number;
    public string $name;
}
