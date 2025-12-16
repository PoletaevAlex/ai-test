<?php
declare(strict_types=1);

namespace App\Services\DataBanks;

use App\Dto\BaseTableDto;
use App\Dto\DataBanks\OtherContactDto;
use App\Dto\DataBanks\PrivatePhoneDto;
use App\Dto\ImportFileDto;
use App\Enums\ExcelImportEnum;
use App\Jobs\ProcessExcelImport;
use App\Models\DataBanks\OtherContact;
use App\Repositories\DataBanks\OtherContactRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class OtherContactService
{
    public function __construct(
        protected OtherContactRepositoryInterface $repository,
        protected PrivatePhoneService             $phoneService
    )
    {
    }

    public function store(OtherContactDto $dto)
    {
        $otherContact = $this->repository->store($dto);
        $this->phoneService->save(PrivatePhoneDto::from([
            'data_bank_id' => $otherContact->id,
            'value' => $dto->privatePhone
        ]));
    }

    public function update(OtherContact $otherContact, OtherContactDto $dto)
    {
        $this->repository->update($otherContact, $dto);
        $this->phoneService->save(PrivatePhoneDto::from([
            'data_bank_id' => $otherContact->id,
            'value' => $dto->privatePhone
        ]));
    }

    public function destroy(OtherContact $otherContact)
    {
        if ($otherContact->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $otherContact->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (OtherContact $model) {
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
        ProcessExcelImport::dispatch(Auth::user(), ExcelImportEnum::OTHER_CONTACT->value, storage_path('app/' . $filePath));
    }
}
