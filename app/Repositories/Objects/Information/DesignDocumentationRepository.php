<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Gpr\GanttDateDto;
use App\Dto\Objects\Information\DesignDocumentationDto;
use App\Models\Objects\DesignDocumentation;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Gpr\GanttRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class DesignDocumentationRepository implements DesignDocumentationRepositoryInterface, GanttRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = DesignDocumentation::select(['id', 'name'])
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

    public function list(ObjectModel $objectModel)
    {
        return DesignDocumentation::select('id', 'name', 'date', 'number', 'user_id', 'completion_date')
            ->where('object_id', $objectModel->id)
            ->orderBy('number')
            ->get();
    }

    public function store(DesignDocumentationDto $dto): DesignDocumentation
    {
        return DesignDocumentation::create($dto->toArray());
    }

    public function update(DesignDocumentation $designDocumentation, DesignDocumentationDto $dto): void
    {
        $designDocumentation->update($dto->toArray());
    }

    public function destroy(DesignDocumentation $designDocumentation): void
    {
        $designDocumentation->delete();
    }

    public function getSection(ObjectModel $objectModel)
    {
        return DesignDocumentation::select('id', 'name', 'order')
            ->orderBy('id')
            ->where('object_id', $objectModel->id)->get();
    }

    public function getListBar(ObjectModel $objectModel)
    {
        return DesignDocumentation::select('id','name',  'cost',
            'start_time','end_time', 'real_start','real_end'
        )
            ->orderBy('id')
            ->where('object_id', $objectModel->id)->get();
    }

    public function saveDate(int $id, GanttDateDto $dto): void
    {
        DesignDocumentation::find($id)->update($dto->toArray());
    }
}
