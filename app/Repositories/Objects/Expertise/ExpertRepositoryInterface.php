<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\ExpertDto;
use App\Models\Objects\Expertise\Expert;
use App\Models\Objects\ObjectModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface ExpertRepositoryInterface
{
    public function list(ObjectModel $objectModel);

    public function store(ExpertDto $dto): Expert;

    public function update(Expert $expert, ExpertDto $dto): Expert;

    public function destroy(Expert $expert): void;
    public function search(ObjectModel $objectModel, BaseSearchDto $request): LengthAwarePaginator;
}
