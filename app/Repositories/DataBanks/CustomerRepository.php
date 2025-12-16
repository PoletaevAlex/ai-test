<?php
declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\CustomerDto;
use App\Models\DataBanks\Customer;
use App\Models\Objects\ObjectModel;
use App\Repositories\Breadcrumb\BreadCrumbRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerRepository implements CustomerRepositoryInterface, BreadCrumbRepositoryInterface
{
    public function __construct(protected  PrivatePhoneRepositoryInterface $phoneRepository)
    {}

    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = Customer::select(['id', 'fio as name'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('fio', 'ilike', prepare_keyword($request->q ?? ''));
            })
            ->when(request()->order === null, function ($query) {
                $query->orderByDesc('id');
            });
        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                if ($key === 'notHave') {
                    foreach ($value as $relationship => $item) {
                        $firstKey = array_key_first($item);
                        $query->whereDoesntHave($relationship, function ($query) use ($item, $firstKey) {
                            $query->where($firstKey, $item[$firstKey]);
                        });
                    }
                    continue;
                }
                if (is_array($value)) {
                    $query = $query->whereIn($key, $value);
                    continue;
                }
                $query = $query->where($key, $value);
            }
        }
        return $query->orderBy('name')
            ->paginate(15);
    }

    public function datatableBuilder(): Builder
    {
        return Customer::select(
            'data_banks.id',
            'number',
            'position',
            'fio',
            'county',
            'district',
            'address',
            'phone',
            'email',
            'contact_person',
            'array_files',
            'private_phone.value as private_phone'
        )->leftJoinSub($this->phoneRepository->getPrivatePhone(), 'private_phone', function (JoinClause $join) {
            $join->on('data_banks.id', '=', 'private_phone.data_bank_id');
        });
    }

    public function store(CustomerDto $dto): Customer
    {
        return Customer::create($dto->toArray());
    }

    public function update(Customer $customer, CustomerDto $dto): void
    {
        $customer->update($dto->toArray());
    }

    public function getBreadcrumbTitle(int $id): string
    {
        return ObjectModel::find($id)->customer->fio;
    }
}
