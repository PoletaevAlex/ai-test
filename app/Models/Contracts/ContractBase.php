<?php

declare(strict_types=1);

namespace App\Models\Contracts;

use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContractBase extends Model
{
    use HasFactory;

    protected $table = 'contracts';

    protected $fillable = [
        'date',
        'subject',
        'number',
        'customer_id',
        'data_bank_id',
        'start_job',
        'end_job',
        'amount'
    ];

    public function checkRelations(): bool
    {
        return false;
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
}
