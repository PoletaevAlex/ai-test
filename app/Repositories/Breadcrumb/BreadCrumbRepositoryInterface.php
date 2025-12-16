<?php

namespace App\Repositories\Breadcrumb;

interface BreadCrumbRepositoryInterface
{
    public function getBreadcrumbTitle(int $id): string;
}
