<?php

namespace App\Models\DataBanks;

use App\Models\Scopes\DataBankScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcontractor extends DataBank
{
    protected $table = 'data_banks';

    public static function boot()
    {
        parent::boot();
        self::addGlobalScope(new DataBankScope());
    }
}
