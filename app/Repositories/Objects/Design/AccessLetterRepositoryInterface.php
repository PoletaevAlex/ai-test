<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Design;

use App\Dto\Objects\Design\AccessLetterDto;
use App\Models\Objects\Design\AccessLetter;
use App\Models\Objects\Design\DesignStatusTzk;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;

interface AccessLetterRepositoryInterface
{
    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function store(AccessLetterDto $dto): AccessLetter;
}
