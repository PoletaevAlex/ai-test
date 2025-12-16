<?php

declare(strict_types=1);

namespace App\Dto\Objects\Gpr;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ContractChartDto extends Data
{
    public string $name;
    public ?int $parentId;
    public int $order;
}
