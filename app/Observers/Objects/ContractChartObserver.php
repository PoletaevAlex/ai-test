<?php

namespace App\Observers\Objects;

use App\Models\Objects\Gpr\ContractChart;

class ContractChartObserver
{
    public function deleting(ContractChart $contractChart): void
    {
        $contractChart->children()->get()->each->delete();
    }
}
