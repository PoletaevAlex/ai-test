<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusStartJobDto;
use App\Models\ReferenceBooks\StatusStartJob;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class StatusStartJobRepository implements StatusStartJobRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = StatusStartJob::select(['id', 'name'])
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
        return StatusStartJob::select('id', 'name', 'color');
    }

    public function store(StatusStartJobDto $dto): void
    {
        StatusStartJob::create($dto->toArray());
    }

    public function update(StatusStartJob $statusStartJob, StatusStartJobDto $dto): void
    {
        $statusStartJob->update($dto->toArray());
    }
}
