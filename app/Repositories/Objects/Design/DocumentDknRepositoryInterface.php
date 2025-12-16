<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\DocumentDknDto;
use App\Models\Objects\Design\CipherModel;
use App\Models\Objects\Design\DocumentDkn;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;

interface DocumentDknRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel, bool $draft): Builder;

    public function store(DocumentDknDto $dto, ObjectModel $objectModel): DocumentDkn;

    public function update(DocumentDkn $documentDkn, DocumentDknDto $dto): void;
}
