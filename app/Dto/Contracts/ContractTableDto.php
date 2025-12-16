<?php

declare(strict_types=1);

namespace App\Dto\Contracts;

use App\Dto\PeriodDto;
use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ContractTableDto extends Data
{
    #[MapInputName("search.value")]
    public ?string $search;
    #[MapInputName("period")]
    public PeriodDto $period;
    public array $customer = [];
    public array $dataBank = [];
}
