<?php

declare(strict_types=1);

namespace App\Dto\Objects\Expertise;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ExpertiseInfoDto extends Data
{
    public ?UploadedFile $file;
    public ?string $agreement;
    public ?string $date;
    public ?string $number;
    public ?string $address;
    public ?string $invoice;
    public ?string $cost;
    public ?array $period = [];
    public ?array $periodAdditional = [];
    public ?int $expert;
}
