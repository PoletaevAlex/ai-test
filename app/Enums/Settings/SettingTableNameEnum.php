<?php

declare(strict_types=1);

namespace App\Enums\Settings;

use App\Enums\DataBanks\DataBankTypeEnum;

enum SettingTableNameEnum: string
{
    case USERS_INDEX = 'users_index';
    case ROLES_INDEX = 'roles_index';
    case CIPHER_INDEX = 'ciphers_index';
    case OBSTRUCTING_FACTORS_INDEX = 'obstructing_factors_index';
    case CAUSE_STOP_INDEX = 'cause_stop_index';
    case LINK_PORTAL_INDEX = 'link_portal_index';
    case DOCUMENT_TYPE_INDEX = 'document_type_index';
    case STATUS_TZK_INDEX = 'status_tzk_index';
    case STATUS_DESIGN_INDEX = 'status_design_index';
    case STATUS_ESTIMATE_INDEX = 'status_estimate_index';
    case STATUS_FILE_INDEX = 'status_file_index';
    case STATUS_START_JOB_INDEX = 'status_start_job_index';
    case SYSTEM_INDEX = 'system_index';
    case DOCUMENT_OPEN_OBJECT_INDEX = 'DOCUMENT_OPEN_OBJECT_INDEX';
    case TEP_REFERENCE_BOOK_INDEX = 'tep_reference_book_index';
    case DOCUMENT_TEMPLATE_INDEX = 'document_template_index';
    case CUSTOMER_INDEX = 'customers';
    case LOCAL_BODIES_INDEX = 'local-bodies';
    case SUBCONTRACTOR_INDEX = 'subcontractors';
    case OTHER_CONTACT_INDEX = 'other-contacts';
    case CONTRACT_INDEX = 'contracts';
    case SUBCONTRACT_INDEX = 'subcontracts';
    case AUCTION_DOC = 'auction_doc';
    case DESIGN_DOC = 'design_doc';
    case IRD_TABLE = 'ird_table';
    case CONTRACT_MANAGER = 'contract_manager';
    case PARAMETER_TOWN = 'parameter_town';
    case DOCUMENT_OPEN = 'document_open';
    case ACCESS_LETTER = 'access_letter';
    case TEO = 'teo';
    case NOTIFICATION = 'notification';
}
