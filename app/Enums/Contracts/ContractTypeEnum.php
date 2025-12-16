<?php

declare(strict_types=1);

namespace App\Enums\Contracts;

enum ContractTypeEnum: string
{
    case CONTRACT = 'contracts';
    case SUBCONTRACT = 'subcontracts';
}
