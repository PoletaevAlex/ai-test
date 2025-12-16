<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusTzkDto;
use App\Models\ReferenceBooks\StatusTzk;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class StatusTzkRepository implements StatusTzkRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = StatusTzk::select(['id', 'name', 'color', 'system'])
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

    public function datatableBuilder(): Builder
    {
        return StatusTzk::select('id', 'name', 'color', 'system');
    }

    public function store(StatusTzkDto $dto): void
    {
        StatusTzk::create($dto->toArray());
    }

    public function update(StatusTzk $statusTzk, StatusTzkDto $dto): void
    {
        $statusTzk->update($dto->toArray());
    }

    public function findByStatus(string $status): ?StatusTzk
    {
        return StatusTzk::where('system', $status)->first();
    }
}
