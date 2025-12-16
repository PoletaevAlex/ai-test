<?php

namespace App\Models\ReferenceBooks;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StatusStartJob extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name' , 'color'
    ];

    public function checkRelations(): bool
    {
        return false;
    }
}
