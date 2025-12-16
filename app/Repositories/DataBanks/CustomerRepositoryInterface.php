<?php
declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\CustomerDto;
use App\Models\DataBanks\Customer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface CustomerRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(): Builder;

    public function store(CustomerDto $dto): Customer;

    public function update(Customer $customer, CustomerDto $dto): void;
}
