<?php
declare(strict_types=1);

namespace App\Dto;

use Spatie\LaravelData\Data;

class BaseSearchDto extends Data
{
    public ?int $page;

    public ?string $q;

    /**
     * @var ?array<int, int> $params
     */
    public ?array $params;
}
