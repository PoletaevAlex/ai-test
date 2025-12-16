<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Information;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Information\AuctionDocumentDto;
use App\Models\Objects\AuctionDocuments\AuctionDocument;
use App\Models\Objects\ObjectModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

interface AuctionDocumentRepositoryInterface
{
    public function search(BaseSearchDto $request): LengthAwarePaginator;

    public function datatableBuilder(ObjectModel $objectModel): Builder;

    public function getByName(string $name, int $objectId): ?AuctionDocument;

    public function store(AuctionDocumentDto $dto): AuctionDocument;

    public function update(AuctionDocument $auctionDocument, AuctionDocumentDto $dto): void;

    public function getAllName(ObjectModel $objectModel);
}
