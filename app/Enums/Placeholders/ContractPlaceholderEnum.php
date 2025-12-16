<?php
declare(strict_types=1);

namespace App\Enums\Placeholders;


enum ContractPlaceholderEnum: string
{
    case CONTRACT_SUBJECT = 'contract_subject';
    case CONTRACT_CONTRACT = 'contract';
    case CONTRACT_DATE = 'contract_date';
    case CONTRACT_CUSTOMER_NAME = 'customer';
    case CONTRACT_START_JOB = 'contract_start_job';
    case CONTRACT_END_JOB = 'contract_end_job';
    case CONTRACT_AMOUNT = 'contract_amount';
}