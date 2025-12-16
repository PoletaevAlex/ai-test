<?php

declare(strict_types=1);

namespace App\Dto\DataBanks;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class PrivatePhoneDto extends Data
{
    public int $dataBankId;
    public ?string $value;
}
