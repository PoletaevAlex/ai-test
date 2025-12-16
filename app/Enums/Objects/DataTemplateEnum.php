<?php

declare(strict_types=1);

namespace App\Enums\Objects;

enum DataTemplateEnum: string
{
    case AUCTION_DOC = 'auction_doc';
    case DESIGN_DOC = 'design_doc';
    case DOCUMENT_OPEN = 'document_open';
}
