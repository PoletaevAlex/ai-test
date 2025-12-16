<?php

namespace App\Models\Contracts;

use App\Models\Objects\ObjectModel;
use App\Models\Scopes\ContractScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends ContractBase
{
    public static function boot()
    {
        parent::boot();
        self::addGlobalScope(new ContractScope());
    }


    public function checkRelations(): bool
    {
        $count = $this->objects->count();
        return $count !== 0;
    }

    public function objects(): HasMany
    {
        return $this->hasMany(ObjectModel::class, 'contract_id');
    }
}
