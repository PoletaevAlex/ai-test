<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Dto\ReferenceBooks\StatusEstimateDto;
use App\Models\ReferenceBooks\StatusEstimate;
use App\Repositories\ReferenceBooks\StatusEstimateRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class StatusEstimateService
{
    public function __construct(
        protected StatusEstimateRepositoryInterface $repository
    )
    {}

    public function destroy(StatusEstimate $statusEstimate)
    {
        if ($statusEstimate->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $statusEstimate->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (StatusEstimate $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(name) like ?",  prepare_keyword($request->search));
                });
            });
    }

}
