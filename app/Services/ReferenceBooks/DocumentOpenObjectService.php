<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Models\ReferenceBooks\DocumentOpenObject;
use App\Repositories\ReferenceBooks\DocumentOpenObjectRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class DocumentOpenObjectService
{
    public function __construct(
        protected DocumentOpenObjectRepositoryInterface $repository
    )
    {}

    public function destroy(DocumentOpenObject $documentOpenObject)
    {
        if ($documentOpenObject->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $documentOpenObject->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (DocumentOpenObject $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(number) like ? OR lower(name) like ?", [prepare_keyword($request->search), prepare_keyword($request->search)]);
                });
            });
    }
}
