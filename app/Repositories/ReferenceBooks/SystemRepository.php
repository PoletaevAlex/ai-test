<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\SystemDto;
use App\Models\ReferenceBooks\System;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class SystemRepository implements SystemRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = System::select(['id', 'name'])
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
        return System::select('id', 'name');
    }

    public function store(SystemDto $dto): void
    {
        System::create($dto->toArray());
    }

    public function update(System $system, SystemDto $dto): void
    {
        $system->update($dto->toArray());
    }
}
