<?php

declare(strict_types=1);

namespace App\Dto\Objects;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ObjectDto extends Data
{
    public ?string $date;
    public string $county;
    public string $district;
    public string $address;
    public ?string $subject;
    public ?string $number;
    public int $customerId;
    public ?int $contractId;
    public int $dataBankId;
    public string $startJob;
    public string $endJob;
    public ?string $amount;
    public ?UploadedFile $file;
}
