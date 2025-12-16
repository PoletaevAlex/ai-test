<?php
declare(strict_types=1);

namespace App\Dto;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class PaginateDto extends Data
{
    public int $page;
    public int $perPage;
}