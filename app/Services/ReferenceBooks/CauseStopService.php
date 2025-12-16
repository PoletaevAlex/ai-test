<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Dto\ReferenceBooks\CauseStopDto;
use App\Models\ReferenceBooks\CauseStop;
use App\Repositories\ReferenceBooks\CauseStopRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class CauseStopService
{
    public function __construct(
        protected CauseStopRepositoryInterface $repository
    )
    {}

    public function destroy(CauseStop $causeStop)
    {
        if ($causeStop->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $causeStop->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (CauseStop $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(name) like ?", prepare_keyword($request->search));
                });
            });
    }

}
