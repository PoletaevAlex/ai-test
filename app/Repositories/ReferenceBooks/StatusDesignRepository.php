<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusDesignDto;
use App\Models\ReferenceBooks\StatusDesign;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class StatusDesignRepository implements StatusDesignRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = StatusDesign::select(['id', 'name', 'color'])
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
        return StatusDesign::select('id', 'name', 'color', 'system');
    }

    public function store(StatusDesignDto $dto): void
    {
        StatusDesign::create($dto->toArray());
    }

    public function update(StatusDesign $statusDesign, StatusDesignDto $dto): void
    {
        $statusDesign->update($dto->toArray());
    }

    public function findByStatus(string $status): ?StatusDesign
    {
        return StatusDesign::where('system', $status)->first();
    }
}
