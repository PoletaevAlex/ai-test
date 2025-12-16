<?php
declare(strict_types=1);

namespace App\Repositories\Objects;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\DataTemplateDto;
use App\Models\Objects\DataTemplate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface DataTemplateRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function store(DataTemplateDto $dto): void;

    public function update(DataTemplate $dataTemplate, DataTemplateDto $dto): void;
}
