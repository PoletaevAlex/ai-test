<?php

namespace App\Models\DataBanks;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrivatePhone extends Model
{
    use HasFactory;

    protected $fillable = [
        'value',
        'data_bank_id'
    ];
}
