<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\Objects\Design\TeoDto;
use App\Dto\Objects\Design\TeoStatusDto;
use App\Models\Objects\Design\Teo;
use App\Models\Objects\ObjectModel;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

interface TeoRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function store(TeoDto $dto): Teo;

    public function update(Teo $teo, TeoStatusDto $dto): void;

    public function getTeoDeadlinesBeettwen(Carbon $startDate, Carbon $endDate): Collection;
}
