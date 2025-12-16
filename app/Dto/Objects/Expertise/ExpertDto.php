<?php

declare(strict_types=1);

namespace App\Dto\Objects\Expertise;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ExpertDto extends Data
{
    public ?int $number;
    public string $designDocumentation;
    public array $expert = [];
    public int $objectId;
}
