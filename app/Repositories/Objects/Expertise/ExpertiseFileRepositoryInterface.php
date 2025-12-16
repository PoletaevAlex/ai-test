<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\ExpertiseFileDto;
use App\Dto\Objects\Expertise\ExpertiseFileTableDto;
use App\Models\Objects\Design\CipherModel;
use App\Models\Objects\Expertise\ExpertiseFile;
use App\Models\Objects\ObjectModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ExpertiseFileRepositoryInterface
{
    public function datatableBuilder(ExpertiseFileTableDto $dto): Builder;

    public function store(ExpertiseFileDto $dto): ExpertiseFile;

    public function update(ExpertiseFile $expertiseFile, ExpertiseFileDto $dto): void;

    public function getByFolder(ObjectModel $objectModel, string $folderName): Collection;

    public function getExpertiseFileDeadlinesBeettwen(Carbon $startDate, Carbon $endDate): Collection;

    public function updateFolder(CipherModel $expertiseFile): void;

    public function isCipherClosed(ExpertiseFileDto $dto): bool;
}
