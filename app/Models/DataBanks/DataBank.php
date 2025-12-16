<?php

namespace App\Models\DataBanks;

use App\Enums\Objects\ContractManagerTypeEnum;
use App\Models\Objects\Information\ContractManager;
use App\Models\Objects\Information\Official;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataBank extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'position',
        'fio',
        'county',
        'district',
        'address',
        'phone',
        'email',
        'contact_person',
        'organization',
        'designation_organization',
        'array_files'
    ];

    protected $casts = [
        'array_files' => 'array'
    ];

    public function checkRelations(): bool
    {
        $count = $this->contractManagers->count()
            + $this->objects->count()
            + $this->officials->count()
            + $this->personResponsible->count();
        return $count !== 0;
    }

    public function objects(): HasMany
    {
        return $this->hasMany(ObjectModel::class, 'customer_id');
    }

    public function personResponsible(): HasMany
    {
        return $this->hasMany(ObjectModel::class, 'data_bank_id');
    }

    public function contractManagers(): HasMany
    {
        return $this->hasMany(ContractManager::class, 'manager_id')
            ->where('manager_type', ContractManagerTypeEnum::DATA_BANK->value);
    }

    public function officials(): HasMany
    {
        return $this->hasMany(Official::class, 'data_bank_id');
    }
}
