<?php
declare(strict_types=1);

namespace App\Services\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Models\ReferenceBooks\Cipher;
use App\Repositories\ReferenceBooks\CipherRepositoryInterface;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class CipherService
{
    public function __construct(
        protected CipherRepositoryInterface $repository
    )
    {}

    public function destroy(Cipher $cipher)
    {
        if ($cipher->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $cipher->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (Cipher $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $query->when($request->search !== null, function (Builder $query) use ($request){
                    $query->whereRaw("lower(number) like ? OR lower(name) like ?", [prepare_keyword($request->search), prepare_keyword($request->search)]);
                });
            });
    }
}
