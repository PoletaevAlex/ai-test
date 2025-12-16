<?php

declare(strict_types=1);

namespace App\Dto\DataBanks;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class LocalBodyDto extends Data
{
    public string $position;
    public string $fio;
    public ?string $county;
    public ?string $district;
    public ?string $address;
    public string $phone;
    public ?string $privatePhone;
    public string $email;
    public string $contactPerson;
}
