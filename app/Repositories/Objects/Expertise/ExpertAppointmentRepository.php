<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\Objects\Expertise\ExpertAppointmentDto;
use App\Models\Objects\Expertise\Expert;
use App\Models\Objects\Expertise\ExpertAppointment;
use App\Models\Objects\ObjectModel;
use App\Models\User;
use App\Repositories\Objects\Expertise\ExpertAppointmentRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Facades\Auth;

class ExpertAppointmentRepository implements ExpertAppointmentRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        $expertsSubQuery = Expert::query()
            ->select([
                'experts.id as expert_row_id',
                'experts.design_documentation'
            ])
            ->selectRaw("STRING_AGG(data_banks.fio, ', ') as data_bank_fios")
            ->from('experts')
            ->crossJoin('data_banks')
            ->whereRaw("experts.expert::text LIKE CONCAT('%\"', data_banks.id, '\"%')")
            ->groupBy('experts.id', 'experts.design_documentation');

        return ExpertAppointment::select(
            'expert_appointments.id as id',
            'expert_appointments.appointment_date as appointment_date',
            'users.name as user_name as user_name',
            'aggr_experts.data_bank_fios as data_bank_fios',
            'aggr_experts.design_documentation as design_documentation',
            'expert_appointments.created_at as created_at'
        )
            ->where('expert_appointments.object_id', $objectModel->id)
            ->leftJoin('users', 'expert_appointments.user_id', '=', 'users.id')
            ->leftJoinSub($expertsSubQuery, 'aggr_experts', function (JoinClause $join) {
                $join->on('expert_appointments.expert_id', '=', 'aggr_experts.expert_row_id');
            });
    }

    public function store(ExpertAppointmentDto $dto): ExpertAppointment
    {
        return ExpertAppointment::create(array_merge($dto->toArray(), ['user_id' => Auth::user()->id]));
    }
}