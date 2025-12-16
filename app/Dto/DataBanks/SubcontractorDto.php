<?php

declare(strict_types=1);

namespace App\Dto\DataBanks;

use Illuminate\Foundation\Http\FormRequest;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class SubcontractorDto extends Data
{
    public string $organization;
    public string $designationOrganization;
    public string $fio;
    public string $position;
    public ?string $address;
    public string $phone;
    public ?string $privatePhone;
    public string $email;
}
