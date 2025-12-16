<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;
use App\Dto\Objects\Design\DesignStatusTzkDto;
use App\Dto\Objects\Design\TeoDto;
use App\Dto\Objects\Design\TeoStatusDto;
use App\Models\Contracts\Contract;
use App\Models\DataBanks\Customer;
use App\Models\Objects\Design\Teo;
use App\Models\Objects\ObjectModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\JoinClause;

class TeoRepository implements TeoRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        return Teo::select('id', 'number', 'file', 'file_name', 'created_at', 'deadline', 'status')
            ->where('object_id', $objectModel->id);
    }

    public function store(TeoDto $dto): Teo
    {
        return Teo::create($dto->toArray());
    }

    public function update(Teo $teo, TeoStatusDto $dto): void
    {
        $teo->update($dto->toArray());
    }

    public function getTeoDeadlinesBeettwen(Carbon $startDate, Carbon $endDate): Collection
    {
        return Teo::whereBetween('deadline', [
            $startDate,
            $endDate
        ])->select([
                    'teos.id as id',
                    'teos.deadline as deadline',
                    'teos.object_id as object_id',
                    'teos.number as number',
                ])
            ->selectRaw("CONCAT(objects.subject,' №', contracts.number, ' - ', customers.fio) as subject")
            ->leftJoinSub(ObjectModel::query(), 'objects', function (JoinClause $join) {
                $join->on('teos.object_id', '=', 'objects.id')
            ->leftJoinSub(Customer::query(), 'customers', function (JoinClause $join) {
                $join->on('customers.id', '=', 'objects.customer_id');
            })
            ->leftJoinSub(Contract::query(), 'contracts', function (JoinClause $join) {
                $join->on('contracts.id', '=', 'objects.contract_id');
            });
            })->get();
    }
}
