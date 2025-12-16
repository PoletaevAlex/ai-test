<?php

namespace App\Models\Folders;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemCategoryFolder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sort',
        'system',
        'type',
        'parent_id'
    ];
}
