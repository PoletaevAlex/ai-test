<?php
declare(strict_types=1);

namespace App\Repositories\Objects;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\DataTemplateDto;
use App\Models\Objects\DataTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class DataTemplateRepository implements DataTemplateRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = DataTemplate::select(['id', 'name', 'template'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('name', 'ilike', prepare_keyword($request->q ?? ''));
            })
            ->where('type', request()->route()->type)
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

    public function store(DataTemplateDto $dto): void
    {
        DataTemplate::create($dto->toArray());
    }

    public function update(DataTemplate $dataTemplate, DataTemplateDto $dto): void
    {
        $dataTemplate->update($dto->toArray());
    }
}
