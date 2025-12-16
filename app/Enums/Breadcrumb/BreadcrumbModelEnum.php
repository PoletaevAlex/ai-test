<?php

namespace App\Enums\Breadcrumb;

use App\Repositories\Users\UserRepository;

enum BreadcrumbModelEnum: string
{
    case USER = 'user';
    case ROLE = 'role';
    CASE DOCUMENT_TEMPLATE = 'document_template';
    CASE CUSTOMER = 'customer';
}
