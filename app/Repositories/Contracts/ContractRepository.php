<?php
declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Dto\BaseSearchDto;
use App\Dto\Contracts\ContractDto;
use App\Models\Contracts\Contract;
use App\Models\DataBanks\Customer;
use App\Models\DataBanks\DataBank;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;

class ContractRepository implements ContractRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = Contract::select(['contracts.*'])
            ->selectRaw("CONCAT(contracts.subject,' №', contracts.number, ' - ', customers.fio) as name")
            ->leftJoinSub(Customer::query(), 'customers', function (JoinClause $join) {
                $join->on('contracts.customer_id', '=', 'customers.id');
            })
            ->when($request->q !== null, function ($query) use ($request) {
                $query->whereRaw("CONCAT(contracts.subject,' №', contracts.number, ' - ', customers.fio) ilike ?",
                    [prepare_keyword($request->q ?? '')]);
            })
            ->when(request()->order === null, function ($query) {
                $query->orderByDesc('id');
            });
        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                /**
                 * @var string $key
                 */
                if (is_array($value)) {
                    $query = $query->whereIn('contracts.' . $key, $value);
                } else {
                    $query = $query->where('contracts.' . $key, $value);
                }
            }
        }
        return $query->orderBy('name')
            ->paginate(15);
    }

    public function datatableBuilder(): Builder
    {
        return Contract::select(
            'contracts.id',
            'system_number',
            'date',
            'subject',
            'contracts.number',
            'customer_id',
            'data_bank_id',
            'start_job',
            'end_job',
            'amount',
            'file',
            'customers.fio as customer',
            'data_banks.fio as data_bank'
        )
            ->leftJoinSub(Customer::query(), 'customers', function (JoinClause $join){
                $join->on('contracts.customer_id', '=', 'customers.id');
            })
            ->leftJoinSub(DataBank::query(), 'data_banks', function (JoinClause $join){
                $join->on('contracts.data_bank_id', '=', 'data_banks.id');
            });
    }

    public function getById(int $id): Contract
    {
        return Contract::where('id', $id)->first();
    }

    public function store(ContractDto $dto): Contract
    {
        return Contract::create($dto->toArray());
    }

    public function update(int $id, ContractDto $dto): void
    {
        $this->getById($id)->update($dto->toArray());
    }
}
