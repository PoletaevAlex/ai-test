<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\ExpertDto;
use App\Models\Objects\Expertise\Expert;
use App\Models\Objects\ObjectModel;
use Illuminate\Pagination\LengthAwarePaginator;

class ExpertRepository implements ExpertRepositoryInterface
{
    public function list(ObjectModel $objectModel)
    {
       return Expert::select('id', 'design_documentation', 'number', 'expert')
            ->where('object_id', $objectModel->id)
            ->orderBy('number')
            ->get();
    }

    public function search(ObjectModel $objectModel, BaseSearchDto $request): LengthAwarePaginator
    {
        $query = Expert::query()
            ->select('experts.id as id')
            ->selectRaw("STRING_AGG(data_banks.fio, ', ') as name")
            ->crossJoin('data_banks')
            ->whereRaw("experts.expert::text LIKE CONCAT('%\"', data_banks.id, '\"%')")
            ->where('experts.object_id', $objectModel->id)
            ->whereNull('data_banks.deleted_at')
            ->groupBy('experts.id');

        $query->when($request->q !== null, function ($query) use ($request) {
            $query->havingRaw("STRING_AGG(data_banks.fio, ', ') ILIKE ?", [prepare_keyword($request->q ?? '')]);
        });
        
        $query->when(request()->order === null, function ($query) {
            $query->orderByDesc('experts.id');
        });

        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                if ($key === 'notHave') {
                    foreach ($value as $relationship => $item) {
                        $firstKey = array_key_first($item);
                        $query->whereDoesntHave($relationship, function ($query) use ($item, $firstKey) {
                            $query->where($firstKey, $item[$firstKey]);
                        });
                    }
                    continue;
                }
                $column = $key === 'id' ? 'experts.id' : $key; 
                if (is_array($value)) {
                    $query->whereIn($column, $value);
                    continue;
                }
                $query->where($column, $value);
            }
        }

        return $query->orderBy('name')
            ->paginate(15);
    }

    public function store(ExpertDto $dto): Expert
    {
        return Expert::create($dto->toArray());
    }

    public function update(Expert $expert, ExpertDto $dto): Expert
    {
        $expert->update($dto->toArray());
        return $expert;
    }

    public function destroy(Expert $expert): void
    {
        $expert->delete();
    }
}
