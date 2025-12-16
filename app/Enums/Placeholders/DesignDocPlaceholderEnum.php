<?php
declare(strict_types=1);

namespace App\Enums\Placeholders;

enum DesignDocPlaceholderEnum: string
{
    case SECTION_NAME = 'design_doc_name';
    case SECTION_COMPLETION_DATE = 'design_doc_completion_date';
    case RESPONSIBLE_PROJECT_ORGANIZATION = 'responsible_project_organization';
    case RESPONSIBLE_CUSTOMER = 'responsible_customer';
}