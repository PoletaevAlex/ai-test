<?php

namespace App\Models\Contracts;

use App\Models\Scopes\ContractScope;

class Subcontractor extends ContractBase
{
    public static function boot()
    {
        parent::boot();
        self::addGlobalScope(new ContractScope());
    }
}
