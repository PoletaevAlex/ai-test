<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Dto\ReferenceBooks\StatusStartJobDto;
use App\Models\ReferenceBooks\StatusStartJob;
use App\Repositories\ReferenceBooks\StatusStartJobRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class StatusStartJobService
{
    public function __construct(
        protected StatusStartJobRepositoryInterface $repository
    )
    {}

    public function destroy(StatusStartJob $statusStartJob)
    {
        if ($statusStartJob->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $statusStartJob->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (StatusStartJob $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(name) like ?",  prepare_keyword($request->search));
                });
            });
    }
}
