<?php

declare(strict_types=1);

namespace App\Dto\Roles;

use Spatie\LaravelData\Attributes\MapName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapName(SnakeCaseMapper::class)]
class RoleStoreDto extends Data
{
    public string $displayName;
    /**
     * @var ?array <int, string> $permissions
     */
    public ?array $permissions;
}
