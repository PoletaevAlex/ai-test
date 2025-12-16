<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use Spatie\LaravelData\Data;

class UpdateFromTableDto extends Data
{
    public ?string $value;

    public string $name;
}
