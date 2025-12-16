<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\AuctionDocumentDto;
use App\Models\Objects\AuctionDocuments\AuctionDocument;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class AuctionDocumentRepository implements AuctionDocumentRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = AuctionDocument::select(['id', 'name'])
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

    public function datatableBuilder(ObjectModel $objectModel): Builder
    {
        return AuctionDocument::select('id', 'number', 'name', 'file', 'name_file', 'comment')
            ->where('object_id', $objectModel->id);
    }

    public function getByName(string $name, int $objectId): ?AuctionDocument
    {
        return AuctionDocument::where('object_id', $objectId)
            ->where('name', $name)->first();
    }

    public function store(AuctionDocumentDto $dto): AuctionDocument
    {
        return AuctionDocument::create($dto->toArray());
    }

    public function update(AuctionDocument $auctionDocument, AuctionDocumentDto $dto): void
    {
        if ($auctionDocument->system === null) {
            $auctionDocument->name = $dto->name;
        }
        $auctionDocument->comment = $dto->comment;
        $auctionDocument->save();
    }

    public function getAllName(ObjectModel $objectModel)
    {
        return AuctionDocument::where('object_id', $objectModel->id)->pluck('name');
    }
}

