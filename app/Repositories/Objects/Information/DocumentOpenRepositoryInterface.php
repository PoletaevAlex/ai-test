<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\DocumentOpenDto;
use App\Models\Objects\Information\DocumentOpen;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface DocumentOpenRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function store(DocumentOpenDto $dto): DocumentOpen;

    public function update(DocumentOpen $documentOpen, DocumentOpenDto $dto): void;
}
