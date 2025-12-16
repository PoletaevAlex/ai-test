<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Enums\Contracts\ContractTypeEnum;
use App\Enums\Objects\ContractManagerTypeEnum;
use App\Models\DataBanks\Subcontractor;
use App\Models\Objects\Information\ContractManager;
use App\Models\Objects\Information\Official;
use App\Models\Objects\ObjectModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ContractManagerRepository implements ContractManagerRepositoryInterface
{
    public array $fields = [
        'id' => 'contract_managers.id',
        'number' => 'contract_managers.number',
        'array_files' => 'contract_managers.array_files',
        'name' => ['users.name', 'subcontractors.fio'],
        'email' => ['users.email', 'subcontractors.email'],
        'position' => ['users.position', 'subcontractors.position'],
        'phone' => ['users.phone', 'subcontractors.phone']
    ];

    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        $subcontractor = Subcontractor::query();
        $user = User::query();
        return ContractManager::
            select($this->formattingSelectFields())
            ->leftJoinSub($subcontractor, 'subcontractors', function (JoinClause $join) {
                $join->on('contract_managers.manager_id', '=', 'subcontractors.id')
                    ->where('contract_managers.manager_type', '=', ContractManagerTypeEnum::DATA_BANK->value);
            })
            ->leftJoinSub($user, 'users', function (JoinClause $join) {
                $join->on('contract_managers.manager_id', '=', 'users.id')
                    ->where('contract_managers.manager_type', '=', ContractManagerTypeEnum::USER->value);
            })
            ->where('object_id', $objectModel->id);
    }

    private function formattingSelectFields(): array
    {
        $selects = [];
        foreach ($this->fields as $key => $item)
        {
            if (is_array($item)) {
              $selects[] = DB::raw(sprintf('COALESCE(%s) as %s', implode(', ', $item), $key));
              continue;
            }
            $selects[] = DB::raw(sprintf('%s as %s', $item, $key));
        }
        return  $selects;
    }

    public function insertArray(array $array): void
    {
        ContractManager::insert($array);
    }

    public function getMaxNumberByObjectId(ObjectModel $objectModel): int
    {
        return ContractManager::where('object_id', $objectModel->id)->max('number') ?? 0;
    }

    public function getAll(ObjectModel $objectModel)
    {
        return Official::where('object_id', $objectModel->id)->get();
    }
}
