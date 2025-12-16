<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Models\ReferenceBooks\StatusTzk;
use App\Repositories\ReferenceBooks\StatusTzkRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class StatusTzkService
{
    public function __construct(
        protected StatusTzkRepositoryInterface $repository
    )
    {}


    public function destroy(StatusTzk $statusTzk)
    {
        if ($statusTzk->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $statusTzk->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (StatusTzk $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(name) like ?",  prepare_keyword($request->search));
                });
            });
    }
}
