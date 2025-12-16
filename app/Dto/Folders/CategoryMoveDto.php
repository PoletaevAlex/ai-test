<?php

declare(strict_types=1);

namespace App\Dto\Folders;

use App\Models\Objects\ObjectModel;
use Spatie\LaravelData\Data;

class CategoryMoveDto extends Data
{
    public array $data;
    public ?ObjectModel $objectModel;
}
