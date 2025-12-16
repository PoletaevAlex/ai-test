<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\StatusFileDto;
use App\Models\ReferenceBooks\StatusFile;
use App\Repositories\ReferenceBooks\StatusFileRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class StatusFileRepository implements StatusFileRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = StatusFile::select(['id', 'name',  'color', 'system'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('name', 'ilike', prepare_keyword($request->q ?? ''));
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
        return $query->orderBy('name')
            ->paginate(15);
    }

    public function datatableBuilder(): Builder
    {
        return StatusFile::select('id', 'name', 'color', 'system');
    }

    public function store(StatusFileDto $dto): void
    {
        StatusFile::create($dto->toArray());
    }

    public function update(StatusFile $statusFile, StatusFileDto $dto): void
    {
        $statusFile->update($dto->toArray());
    }

    public function findByStatus(string $status): StatusFile
    {
        return StatusFile::where('system', $status)->first();
    }
}
