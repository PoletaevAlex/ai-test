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

class TepReferenceBookRepository implements TepReferenceBookRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = TepReferenceBook::select('id', 'address as name', 'address', 'parameters')
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('address', 'ilike', prepare_keyword($request->q ?? ''));
            })
            ->when(request()->order === null, function ($query) {
                $query->orderByDesc('id');
            });
        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                /**
                 * @var string $key
                 */
                if (is_array($value)) {
                    $query = $query->whereIn($key, $value);
                } else {
                    $query = $query->where($key, $value);
                }
            }
        }
        return $query->orderBy('address')
            ->paginate(15);
    }

    public function insert(TepReferenceBookDto $dto): TepReferenceBook
    {
        return TepReferenceBook::create($dto->toArray());
    }

    public function update(TepReferenceBook $tepReferenceBook, TepReferenceBookDto $dto): void
    {
        $tepReferenceBook->update($dto->toArray());
    }

    public function datatableBuilder(): Builder
    {
        return TepReferenceBook::query()
            ->select('tep_reference_books.id', 'address', 'parameters')
            ->leftJoinSub(
                TepReferenceBook::query()->selectRaw("id as tep_id, json_array_elements(parameters) as parameter"),
                'self', 'self.tep_id', 'tep_reference_books.id'
            )
            ->groupBy(['tep_reference_books.id']);
    }

    public function getByAddress(string $address): ?TepReferenceBook
    {
        return TepReferenceBook::where('address', $address)->first();
    }
}
