<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\IrdDto;
use App\Models\Objects\Information\Ird;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class IrdRepository implements IrdRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = Ird::select(['id', 'name'])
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
        return Ird::select('id', 'name', 'number', 'file', 'name_file', 'comment')
            ->where('object_id', $objectModel->id);
    }

    public function store(IrdDto $dto): Ird
    {
        return Ird::create($dto->toArray());
    }

    public function update(Ird $ird, IrdDto $dto): void
    {
        $ird->update($dto->toArray());
    }
}
