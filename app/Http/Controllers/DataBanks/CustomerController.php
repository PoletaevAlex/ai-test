<?php
declare(strict_types=1);

namespace App\Http\Controllers\DataBanks;

use App\Dto\BaseTableDto;
use App\Dto\DataBanks\FileStoreDto;
use App\Dto\ImportFileDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\DataBanks\CustomerRequest;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\CustomerDto;

use App\Http\Requests\ImportRequest;
use App\Services\DataBanks\CustomerService;
use App\Repositories\DataBanks\CustomerRepositoryInterface;

use App\Models\DataBanks\Customer;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    public function __construct(
        protected CustomerService $service,
        protected CustomerRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('customers_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(CustomerRequest $request): void
    {
        $this->authorize('customers_create');
        $this->service->store(CustomerDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(Customer $customer, CustomerRequest $request): void
    {
        $this->authorize('customers_update');
        $this->service->update($customer, CustomerDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(Customer $customer): void
    {
        $this->authorize('customers_destroy');
        $this->service->destroy($customer);
    }

    public function import(ImportRequest $request): void
    {
        $this->service->import(ImportFileDto::from($request));
    }
}
