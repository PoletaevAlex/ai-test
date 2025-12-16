<?php
declare(strict_types=1);

namespace App\Services\DataBanks;

use App\Dto\BaseTableDto;
use App\Dto\DataBanks\CustomerDto;
use App\Dto\DataBanks\PrivatePhoneDto;
use App\Dto\ImportFileDto;
use App\Enums\ExcelImportEnum;
use App\Jobs\ProcessExcelImport;
use App\Models\DataBanks\Customer;
use App\Repositories\DataBanks\CustomerRepositoryInterface;
use App\Repositories\DataBanks\PrivatePhoneRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class CustomerService
{
    public function __construct(
        protected CustomerRepositoryInterface $repository,
        protected PrivatePhoneService $phoneService
    )
    {}

    public function store(CustomerDto $dto)
    {
        $customer = $this->repository->store($dto);
        $this->phoneService->save(PrivatePhoneDto::from([
            'data_bank_id' => $customer->id,
            'value' => $dto->privatePhone
        ]));
    }

    public function update(Customer $customer, CustomerDto $dto): void
    {
        $this->repository->update($customer, $dto);
        $this->phoneService->save(PrivatePhoneDto::from([
            'data_bank_id' => $customer->id,
            'value' => $dto->privatePhone
        ]));
    }

    public function destroy(Customer $customer)
    {
        if ($customer->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $customer->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (Customer $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                if ($request->search !== null) {
                    $search = prepare_keyword($request->search);
                    $searchPhone = prepare_keyword($request->search, true);
                    $query->where(function ($query) use ($search, $searchPhone) {
                        $query->whereRaw("lower(position) like ? OR lower(fio) like ? OR lower(county) like ? OR
                            lower(district) like ? OR lower(address) like ? OR lower(email) like ? OR lower(contact_person) like ? OR
                            regexp_replace(phone, '(?:^\+|[ ()\-./]+)', '', 1, 0)::text like ? OR
                            regexp_replace(private_phone.value, '(?:^\+|[ ()\-./]+)', '', 1, 0)::text like ?
                            ", [
                            $search, $search, $search, $search,
                            $search, $search, $search,
                            $searchPhone, $searchPhone
                        ]);
                    });
                }
            });
    }

    public function import(ImportFileDto $dto): void
    {
        $filePath = $dto->file->store('imports');
        ProcessExcelImport::dispatch(Auth::user(), ExcelImportEnum::CUSTOMER->value, storage_path('app/' . $filePath));
    }
}
