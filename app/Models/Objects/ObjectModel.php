<?php

declare(strict_types=1);

namespace App\Models\Objects;

use App\Models\Contracts\Contract;
use App\Models\DataBanks\Customer;
use App\Models\Objects\AuctionDocuments\AuctionDocument;
use App\Models\Objects\Gpr\ContractChart;
use App\Models\Objects\Information\ContractManager;
use App\Models\Objects\Information\DocumentOpen;
use App\Models\Objects\Information\Ird;
use App\Models\Objects\Information\Official;
use App\Models\Objects\Information\ParameterTown;
use App\Models\Objects\Information\TepObject;
use App\Models\TepReferenceBooks\TepReferenceBook;
use App\Services\Files\FileSystemService;
use App\Services\Objects\Information\DesignDocumentService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ObjectModel extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'objects';

    protected $fillable = [
        'customer_id',
        'contract_id',
        'subject',
        'county',
        'district',
        'address',
        'number',
        'date',
        'amount',
        'start_job',
        'end_job',
        'user_id',
        'data_bank_id',
        'length',
        'width',
        'count_object',
        'location',
        'design_doc_cost',
        'tzk_data_bank_id',
        'design_data_bank_id'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function file(): Attribute
    {
        return Attribute::make(
            get: function ($file) {
                if ($file === null) return null;
                $fileSystem = new FileSystemService();
                return route('href_document', $fileSystem->getDisk($file)->toArray());
            }
        );
    }

    public function costCardFile(): Attribute
    {
        return Attribute::make(
            get: function ($file) {
                if ($file === null) return null;
                $fileSystem = new FileSystemService();
                return route('href_document', $fileSystem->getDisk($file)->toArray());
            }
        );
    }

    public function auctionDocuments(): HasMany
    {
        return $this->hasMany(AuctionDocument::class, 'object_id');
    }

    public function designDocumentations(): HasMany
    {
        return $this->hasMany(DesignDocumentation::class, 'object_id');
    }

    public function irds(): HasMany
    {
        return $this->hasMany(Ird::class, 'object_id');
    }

    public function contractManagers(): HasMany
    {
        return $this->hasMany(ContractManager::class, 'object_id');
    }

    public function officials(): HasMany
    {
        return $this->hasMany(Official::class, 'object_id');
    }

    public function tepObject(): HasMany
    {
        return $this->hasMany(TepObject::class, 'object_id');
    }

    public function parameterTowns(): HasMany
    {
        return $this->hasMany(ParameterTown::class, 'object_id');
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function documentOpens(): HasMany
    {
        return $this->hasMany(DocumentOpen::class, 'object_id');
    }

    public function contractCharts(): HasMany
    {
        return $this->hasMany(ContractChart::class, 'object_id');
    }
}
