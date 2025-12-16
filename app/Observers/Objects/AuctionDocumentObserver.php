<?php

namespace App\Observers\Objects;

use App\Facades\FileSystemFacade;
use App\Models\Objects\AuctionDocuments\AuctionDocument;

class AuctionDocumentObserver
{
    public function creating(AuctionDocument $auctionDocument): void
    {
        if ($auctionDocument->number === null) {
            $auctionDocument->number = (AuctionDocument::where('object_id', $auctionDocument->object_id)->max('number') ?: 0) + 1;
        }
    }

    public function deleting(AuctionDocument $auctionDocument): void
    {
        $filePath = $auctionDocument->getRawOriginal('file');
        if ($filePath) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($filePath)
            );
        }
    }
}
