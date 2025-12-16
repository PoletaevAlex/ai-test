<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Models\DataBanks\DataBank;
use App\Models\Objects\Information\Official;
use App\Models\Objects\ObjectModel;
use App\Repositories\DataBanks\PrivatePhoneRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;

class OfficialRepository implements OfficialRepositoryInterface
{
    public function __construct(protected  PrivatePhoneRepositoryInterface $phoneRepository)
    {}

    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = Official::select(['id', 'name'])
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

    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        return Official::select(
            'officials.id as id',
            'data_banks.id as id_data',
            'officials.number as number',
            'data_banks.position as position',
            'data_banks.fio as fio',
            'data_banks.county as county',
            'data_banks.district as district',
            'data_banks.address as address',
            'data_banks.phone as phone',
            'data_banks.email as email',
            'officials.array_files as array_files',
            'data_banks.contact_person as contact_person',
            'private_phone.value as private_phone'
        )
            ->where('object_id', $objectModel->id)
            ->leftJoinSub(DataBank::query(), 'data_banks', function (JoinClause $join) {
                $join->on('data_banks.id', '=', 'officials.data_bank_id');
            })->leftJoinSub($this->phoneRepository->getPrivatePhone(), 'private_phone', function (JoinClause $join) {
                $join->on('data_banks.id', '=', 'private_phone.data_bank_id');
            });
    }

    public function getAll(ObjectModel $objectModel)
    {
        return Official::where('object_id', $objectModel->id)->get();
    }

    public function getMaxNumberByObjectId(ObjectModel $objectModel): int
    {
        return Official::where('object_id', $objectModel->id)->max('number') ?? 0;
    }

    public function insertArray(array $array): void
    {
        Official::insert($array);
    }
}
