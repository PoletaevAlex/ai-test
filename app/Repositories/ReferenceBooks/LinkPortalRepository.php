<?php
declare(strict_types=1);

namespace App\Repositories\ReferenceBooks;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\LinkPortalDto;
use App\Enums\ReferenceBooks\LinkPortalEnum;
use App\Models\ReferenceBooks\LinkPortal;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class LinkPortalRepository implements LinkPortalRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = LinkPortal::select(['id', 'name', 'system', 'url'])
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
        return LinkPortal::select(['id', 'name', 'url', 'system']);
    }

    public function store(LinkPortalDto $dto): void
    {
        LinkPortal::create($dto->toArray());
    }

    public function update(LinkPortal $linkPortal, LinkPortalDto $dto): void
    {
        $linkPortal->url = $dto->url;
        if (!LinkPortalEnum::tryFrom($linkPortal->system)) {
            $linkPortal->name = $dto->name;
        }
        $linkPortal->save();
    }
}
