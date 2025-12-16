<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Dto\ReferenceBooks\StatusFileDto;
use App\Models\ReferenceBooks\StatusFile;
use App\Repositories\ReferenceBooks\StatusFileRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class StatusFileService
{
    public function __construct(
        protected StatusFileRepositoryInterface $repository
    )
    {}

    public function destroy(StatusFile $statusFile)
    {
        if ($statusFile->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $statusFile->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (StatusFile $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(name) like ?",  prepare_keyword($request->search));
                });
            });
    }
}
