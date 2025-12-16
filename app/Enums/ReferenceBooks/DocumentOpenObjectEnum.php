<?php
declare(strict_types=1);

namespace App\Enums\ReferenceBooks;

enum DocumentOpenObjectEnum: string
{
    case ADDRESS = 'address';
    case DISTRICT = 'district';
    case CONTRACT_NUMBER = 'contract_number';
    case CONTRACT_DATE = 'contract_date';
    case DATE_CERTIFICATE = 'date_certificate';
    case POSITION_TU = 'position_tu';
    case FIO_TU = 'fio_tu';
    case POSITION_ITN = 'position_itn';
    case FIO_ITN = 'fio_itn';
    case NAME_GENERAL_CONTRACT = 'name_general_contract';
    case POSITION_GENERAL_CONTRACT = 'position_general_contract';
    case FIO_GENERAL_CONTRACT = 'fio_general_contract';
    case NAME_ADMINISTRATION = 'name_administration';
    case POSITION_ADMINISTRATION = 'position_administration';
    case FIO_ADMINISTRATION = 'fio_administration';
    case NAME_DEPUTIES = 'name_deputies';
    case POSITION_DEPUTIES = 'position_deputies';
    case FIO_DEPUTIES = 'fio_deputies';
    case APARTMENT_NUMBER = 'apartment_number';
    case FIO_REPRESENTATIVE = 'fio_representative';
    case NAME_UK = 'name_uk';
    case POSITION_UK = 'position_uk';
    case FIO_UK = 'fio_uk';
    case DATE_CLOSE_JOB = 'date_close_job';
}
