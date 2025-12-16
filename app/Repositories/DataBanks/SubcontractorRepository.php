<?php
declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\SubcontractorDto;
use App\Models\DataBanks\Subcontractor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;

class SubcontractorRepository implements SubcontractorRepositoryInterface
{
    public function __construct(protected  PrivatePhoneRepositoryInterface $phoneRepository)
    {}

    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = Subcontractor::select(['id', 'fio as name'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('fio', 'ilike', prepare_keyword($request->q ?? ''));
            })
            ->when(request()->order === null, function ($query) {
                $query->orderByDesc('id');
            });
        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                /**
                 * @var string $key
                 */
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
        return Subcontractor::select(
            'data_banks.id',
            'number',
            'position',
            'fio',
            'address',
            'phone',
            'email',
            'organization',
            'designation_organization',
            'private_phone.value as private_phone'
        )->leftJoinSub($this->phoneRepository->getPrivatePhone(), 'private_phone', function (JoinClause $join) {
            $join->on('data_banks.id', '=', 'private_phone.data_bank_id');
        });
    }

    public function store(SubcontractorDto $dto): Subcontractor
    {
        return Subcontractor::create($dto->toArray());
    }

    public function update(Subcontractor $subcontractor, SubcontractorDto $dto): void
    {
        $subcontractor->update($dto->toArray());
    }
}
