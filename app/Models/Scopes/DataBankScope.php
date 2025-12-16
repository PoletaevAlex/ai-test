<?php

namespace App\Models\Scopes;

use App\Enums\DataBanks\DataBankTypeEnum;
use App\Models\DataBanks\Customer;
use App\Models\DataBanks\LocalBody;
use App\Models\DataBanks\Subcontractor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class DataBankScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $type = match (true) {
            $model instanceof Customer => DataBankTypeEnum::CUSTOMER->value,
            $model instanceof LocalBody => DataBankTypeEnum::LOCAL_BODIES->value,
            $model instanceof Subcontractor => DataBankTypeEnum::SUBCONTRACTOR->value,
            default => DataBankTypeEnum::OTHER_CONTACT->value
        };
        $builder->where($model->getTable() . '.type', $type);
    }
}
