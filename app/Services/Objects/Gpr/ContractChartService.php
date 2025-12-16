<?php
declare(strict_types=1);

namespace App\Services\Objects\Gpr;

use App\Dto\Objects\Gpr\ContractChartDto;
use App\Models\Objects\Gpr\ContractChart;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Gpr\ContractChartRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class ContractChartService
{
    public function __construct(
        protected ContractChartRepositoryInterface $repository
    )
    {}

    public function destroy(ContractChart $contractChart): void
    {
        $contractChart->delete();
    }
}
