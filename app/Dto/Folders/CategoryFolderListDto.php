<?php

declare(strict_types=1);

namespace App\Dto\Folders;

use App\Models\Objects\ObjectModel;
use Spatie\LaravelData\Data;

class CategoryFolderListDto extends Data
{
    public string $type;
    public ?ObjectModel $objectModel;
}
