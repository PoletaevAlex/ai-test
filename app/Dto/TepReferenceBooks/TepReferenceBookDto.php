<?php

declare(strict_types=1);

namespace App\Dto\TepReferenceBooks;

use Spatie\LaravelData\Data;

class TepReferenceBookDto extends Data
{
    public string $address;
    public array $parameters = [];
}
