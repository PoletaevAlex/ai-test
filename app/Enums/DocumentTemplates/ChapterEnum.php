<?php

declare(strict_types=1);

namespace App\Enums\DocumentTemplates;

enum ChapterEnum: string
{
    case ALL = 'all';
    case CONTRACT_MANAGER = 'contract_manager';
    case OFFICIAL = 'official';
    case DOCUMENT_OPEN = 'document_open';
    case ACCESS_LETTER='access_letter';
    case EXPERTISE = 'expertise';
    case PREPARING_PRINTING_FILES = 'preparing_printing_files';
    case PAYMENT_SET = 'payment_set';
    case EXECUTIVE_DOCUMENTATION = 'executive_documentation';
    case CAUSE_STOP = 'cause_stop';
    case OBSTRUCTING_FACTOR = 'obstructing_factor';
    case RECEIPT = 'receipt';
    case ADMISSION = 'admission';
}
