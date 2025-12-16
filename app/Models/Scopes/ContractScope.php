<?php

namespace App\Models\Scopes;

use App\Enums\Contracts\ContractTypeEnum;
use App\Models\Contracts\Contract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ContractScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $type = match (true) {
            $model instanceof Contract => ContractTypeEnum::CONTRACT->value,
            default => ContractTypeEnum::SUBCONTRACT->value
        };
        $builder->where($model->getTable() . '.type', $type);
    }
}
