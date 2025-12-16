<?php

declare(strict_types=1);

namespace App\Dto\Users;

use App\Enums\ActiveEnum;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class UserStoreDto extends Data
{
    public ?UploadedFile $image;
    public string $login;
    public ?string $password;
    public string $name;
    #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d')]
    public Carbon $dateOfBirth;
    public string $phone;
    public int $role;
    public string $email;
    public string $position;
    public string $passportSeries;
    public string $passportIssued;
    #[WithCast(DateTimeInterfaceCast::class, format: 'Y-m-d')]
    public Carbon $passportDate;
    public string $passportCode;
    public string $address;
    public ?string $comment;
    public ActiveEnum $active;
    public bool $deleteAvatar = false;
    public ?string $organization;
}
