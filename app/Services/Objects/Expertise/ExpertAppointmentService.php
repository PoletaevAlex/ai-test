<?php
declare(strict_types=1);

namespace App\Services\Objects\Expertise;

use App\Dto\BaseTableDto;
use App\Dto\Objects\Expertise\ExpertAppointmentDto;
use App\Models\Objects\Expertise\ExpertAppointment;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Expertise\ExpertAppointmentRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;

class ExpertAppointmentService
{
    public function __construct(
        protected ExpertAppointmentRepositoryInterface $repository
    ) {
    }

    public function store(ExpertAppointmentDto $dto): void
    {
        $this->repository->store($dto);
    }

    public function destroy(ExpertAppointment $expertAppointment): void
    {
        $expertAppointment->delete();
    }

    public function datatable(ObjectModel $objectModel, BaseTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (ExpertAppointment $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
                //
            });
    }
}