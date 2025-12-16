<?php

declare(strict_types=1);

namespace App\Dto\Contracts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class ContractDto extends Data
{
    public string $date;
    public string $subject;
    public string $number;
    public int $customerId;
    public int $dataBankId;
    public string $startJob;
    public string $endJob;
    public string $amount;
    public ?UploadedFile $file;
}
