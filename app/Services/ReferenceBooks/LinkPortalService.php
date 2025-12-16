<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Dto\ReferenceBooks\LinkPortalDto;
use App\Enums\ReferenceBooks\LinkPortalEnum;
use App\Models\ReferenceBooks\LinkPortal;
use App\Repositories\ReferenceBooks\LinkPortalRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class LinkPortalService
{
    public function __construct(
        protected LinkPortalRepositoryInterface $repository
    )
    {}

    public function destroy(LinkPortal $linkPortal)
    {
        if (LinkPortalEnum::tryFrom($linkPortal->system) || $linkPortal->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $linkPortal->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (LinkPortal $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(name) like ?",  prepare_keyword($request->search));
                });
            });
    }
}
