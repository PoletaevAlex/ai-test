<?php

namespace App\Observers\Folders;

use App\Models\Folders\CategoryFolder;

class CategoryFolderObserver
{
    public function creating(CategoryFolder $categoryFolder): void
    {
        if ($categoryFolder->sort === null) {
            $categoryFolder->sort = (CategoryFolder::where('object_id', $categoryFolder->object_id)
                    ->where('type', $categoryFolder->type)
                    ->where('parent_id', $categoryFolder->parent_id)
                        ->max('sort') ?: 0) + 1;
        }
    }
}
