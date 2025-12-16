<?php

declare(strict_types=1);

namespace App\Enums\Objects;

enum ContractManagerTypeEnum: string
{
    case USER = 'user';
    case DATA_BANK = 'data_bank';
}
