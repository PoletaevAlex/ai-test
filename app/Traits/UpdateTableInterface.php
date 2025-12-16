<?php

declare(strict_types=1);

namespace App\Traits;

use App\Dto\Objects\Design\UpdateFromTableDto;
use App\Models\UpdateModelTableInterface;

interface UpdateTableInterface
{
    public function updateFromTable(UpdateModelTableInterface $model, UpdateFromTableDto $dto): void;
}
