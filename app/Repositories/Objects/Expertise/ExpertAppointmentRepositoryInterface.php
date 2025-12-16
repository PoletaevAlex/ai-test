<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\Objects\Expertise\ExpertAppointmentDto;
use App\Models\Objects\Expertise\ExpertAppointment;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;

interface ExpertAppointmentRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function store(ExpertAppointmentDto $dto): ExpertAppointment;
}
