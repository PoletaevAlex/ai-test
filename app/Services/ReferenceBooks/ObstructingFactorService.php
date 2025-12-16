<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Models\ReferenceBooks\ObstructingFactor;
use App\Repositories\ReferenceBooks\ObstructingFactorRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class ObstructingFactorService
{
    public function __construct(
        protected ObstructingFactorRepositoryInterface $repository
    )
    {}

    public function destroy(ObstructingFactor $obstructingFactor)
    {
        if ($obstructingFactor->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $obstructingFactor->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (ObstructingFactor $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(name) like ?",  prepare_keyword($request->search));
                });
            });
    }
}
