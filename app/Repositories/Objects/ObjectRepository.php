<?php
declare(strict_types=1);

namespace App\Repositories\Objects;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\UpdateDesignDataBankDto;
use App\Dto\Objects\Information\ParameterTownDto;
use App\Dto\Objects\Information\UpdateDataBankDto;
use App\Dto\Objects\ObjectDto;
use App\Dto\Objects\UpdateUserDataDto;
use App\Models\DataBanks\Customer;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;

class ObjectRepository implements ObjectRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = ObjectModel::select(['id', 'name'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('name', 'ilike', prepare_keyword($request->q ?? ''));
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
                    $query = $query->whereIn($key, $value);
                } else {
                    $query = $query->where($key, $value);
                }
            }
        }
        return $query->orderBy('name')
            ->paginate(15);
    }

    public function getList(): array
    {
        return ObjectModel::select(
            'objects.id as id',
            'customer_id',
            'customers.fio as customer',
            'objects.address as address',
            'objects.county as county',
            'objects.district as district',
            'objects.start_job as start_job',
            'objects.end_job as end_job',
        )
            ->selectRaw("CONCAT(objects.subject, ' №',objects.number) as contract")
            ->leftJoinSub(Customer::query(), 'customers', function (JoinClause $join) {
                $join->on('customers.id', '=', 'objects.customer_id');
            })
            ->get()
            ->toArray();
    }

    public function update(ObjectModel $objectModel, ParameterTownDto|ObjectDto|UpdateUserDataDto $dto): void
    {
        $objectModel->update($dto->toArray());
    }

    public function store(ObjectDto $dto): ObjectModel
    {
        return ObjectModel::create($dto->toArray());
    }

    public function getTzkDataBank(ObjectModel $objectModel): array
    {
        return [
            'tzk_data_bank_id' => $objectModel->tzk_data_bank_id
        ];
    }

    public function updateTzkDataBank(ObjectModel $objectModel, UpdateDataBankDto $dto): void
    {
        $objectModel->update($dto->toArray());
    }

    public function getDesignDataBank(ObjectModel $objectModel): array
    {
        return [
            'design_data_bank_id' => $objectModel->design_data_bank_id
        ];
    }

    public function updateDesignDataBank(ObjectModel $objectModel, UpdateDesignDataBankDto $dto): void
    {
        $objectModel->update($dto->toArray());
    }

    public function getCostCard(ObjectModel $objectModel): array
    {
        return [
            'cost_card' => $objectModel->cost_card_file,
            'cost_card_name' => $objectModel->cost_card_file_name
        ];
    }
}
