<?php

declare(strict_types=1);

namespace App\Dto\Objects\Design;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class AccessLetterTemplateDataDto extends Data
{
    public string $fio;
    public string $passport;
}