<?php

namespace App\Models\DataBanks;

use App\Models\Contracts\Contract;
use App\Models\Objects\ObjectModel;
use App\Models\Scopes\DataBankScope;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends DataBank
{
    protected $table = 'data_banks';

    public static function boot()
    {
        parent::boot();
        self::addGlobalScope(new DataBankScope());
    }

    public function checkRelations(): bool
    {
        $count = $this->contracts->count() +
                $this->objects->count();
        return $count !== 0;
    }

    public function objects(): HasMany
    {
        return $this->hasMany(ObjectModel::class, 'customer_id');
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class, 'customer_id');
    }
}
