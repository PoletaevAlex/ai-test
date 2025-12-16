<?php
declare(strict_types=1);

namespace App\Repositories\DataBanks;

use App\Dto\BaseSearchDto;
use App\Models\DataBanks\DataBank;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class DataBankRepository implements DataBankRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = DataBank::select(['id', 'fio as name'])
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
        return DataBank::select('id');
    }

    public function getList(): Collection
    {
        return DataBank::select('id', 'fio')->get();
    }

    public function searchWithData(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = DataBank::selectRaw("id as id, CONCAT(fio, ', ', phone, ', ', email) as name")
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
}
