<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\DesignDocumentationDto;
use App\Models\Objects\DesignDocumentation;
use App\Models\Objects\ObjectModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface DesignDocumentationRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function list(ObjectModel $objectModel);

    public function store(DesignDocumentationDto $dto): DesignDocumentation;

    public function update(DesignDocumentation $designDocumentation, DesignDocumentationDto $dto): void;

    public function destroy(DesignDocumentation $designDocumentation): void;
}
