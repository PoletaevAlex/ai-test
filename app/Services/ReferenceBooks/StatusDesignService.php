<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Dto\ReferenceBooks\StatusDesignDto;
use App\Models\ReferenceBooks\StatusDesign;
use App\Repositories\ReferenceBooks\StatusDesignRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class StatusDesignService
{
    public function __construct(
        protected StatusDesignRepositoryInterface $repository
    )
    {}

    public function destroy(StatusDesign $statusDesign)
    {
        if ($statusDesign->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $statusDesign->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (StatusDesign $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(name) like ?",  prepare_keyword($request->search));
                });
            });
    }
}
