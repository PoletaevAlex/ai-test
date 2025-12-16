<?php
declare(strict_types=1);

namespace App\Repositories\TepReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\TepReferenceBooks\TepReferenceBookDto;
use App\Models\Objects\ObjectModel;
use App\Models\TepReferenceBooks\TepReferenceBook;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Pagination\LengthAwarePaginator;

interface TepReferenceBookRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function update(TepReferenceBook $tepReferenceBook, TepReferenceBookDto $dto): void;

    public function insert(TepReferenceBookDto $dto): TepReferenceBook;

    public function datatableBuilder(): Builder;

    public function getByAddress(string $address): ?TepReferenceBook;
}
