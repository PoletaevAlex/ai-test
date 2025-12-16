<?php
declare(strict_types=1);

namespace App\Services\DataBanks;

use App\Dto\BaseTableDto;
use App\Dto\DataBanks\PrivatePhoneDto;
use App\Dto\DataBanks\SubcontractorDto;
use App\Dto\ImportFileDto;
use App\Enums\ExcelImportEnum;
use App\Jobs\ProcessExcelImport;
use App\Models\DataBanks\Subcontractor;
use App\Repositories\DataBanks\SubcontractorRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class SubcontractorService
{
    public function __construct(
        protected SubcontractorRepositoryInterface $repository,
        protected PrivatePhoneService              $phoneService
    )
    {
    }

    public function store(SubcontractorDto $dto)
    {
        $subcontractor = $this->repository->store($dto);
        $this->phoneService->save(PrivatePhoneDto::from([
            'data_bank_id' => $subcontractor->id,
            'value' => $dto->privatePhone
        ]));
    }

    public function update(Subcontractor $subcontractor, SubcontractorDto $dto)
    {
        $this->repository->update($subcontractor, $dto);
        $this->phoneService->save(PrivatePhoneDto::from([
            'data_bank_id' => $subcontractor->id,
            'value' => $dto->privatePhone
        ]));
    }

    public function destroy(Subcontractor $subcontractor)
    {
        if ($subcontractor->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $subcontractor->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (Subcontractor $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                if ($request->search !== null) {
                    $search = prepare_keyword($request->search);
                    $searchPhone = prepare_keyword($request->search, true);
                    $query->where(function ($query) use ($search, $searchPhone) {
                        $query->whereRaw("lower(position) like ? OR lower(fio) like ? OR lower(organization) like ? OR
                            lower(designation_organization) like ? OR lower(address) like ? OR lower(email) like ? OR
                            regexp_replace(phone, '(?:^\+|[ ()\-./]+)', '', 1, 0)::text like ? OR
                            regexp_replace(private_phone.value, '(?:^\+|[ ()\-./]+)', '', 1, 0)::text like ?
                            ", [
                            $search, $search, $search, $search,
                            $search, $search,
                            $searchPhone, $searchPhone
                        ]);
                    });
                }
            });
    }

    public function import(ImportFileDto $dto): void
    {
        $filePath = $dto->file->store('imports');
        ProcessExcelImport::dispatch(Auth::user(), ExcelImportEnum::SUBCONTRACTOR->value, storage_path('app/' . $filePath));
    }
}
