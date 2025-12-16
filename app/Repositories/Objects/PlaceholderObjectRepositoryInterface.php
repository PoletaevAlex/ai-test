<?php

namespace App\Repositories\Objects;

use App\Models\Objects\ObjectModel;

interface PlaceholderObjectRepositoryInterface
{
    public function findDataForTemplate(int $id): ?ObjectModel;
}