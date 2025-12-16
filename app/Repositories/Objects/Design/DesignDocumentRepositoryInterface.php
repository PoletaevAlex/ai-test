<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\DesignDocumentDto;
use App\Dto\Objects\Design\DesignDocumentTableDto;
use App\Models\Objects\Design\CipherModel;
use App\Models\Objects\Design\DesignDocument;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface DesignDocumentRepositoryInterface
{
    public function datatableBuilder(DesignDocumentTableDto $dto, ObjectModel $objectModel, bool $draft): Builder;

    public function store(DesignDocumentDto $dto): DesignDocument;

    public function update(DesignDocument $designDocument, DesignDocumentDto $dto): void;

    public function findByObject(ObjectModel $objectModel): Collection;

    public function updateFolder(CipherModel $designDocument): void;
}
