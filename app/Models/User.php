<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Objects\ContractManagerTypeEnum;
use App\Models\Objects\DesignDocumentation;
use App\Models\Objects\Information\ContractManager;
use App\Models\Objects\ObjectModel;
use App\Models\Settings\SettingTable;
use App\Models\Users\DocumentUser;
use App\Services\Files\FileSystemService;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Scopes\ActiveScope;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property SupportCollection $roles<\Spatie\Permission\Models\Role>
 */
class User extends Authenticatable implements JWTSubject
{
    use HasFactory;
    use SoftDeletes;
    use HasRoles,
        Notifiable;

    protected $fillable = [
        'login',
        'password',
        'name',
        'date_of_birth',
        'phone',
        'email',
        'position',
        'passport_series',
        'passport_issued',
        'passport_date',
        'passport_code',
        'address',
        'comment',
        'active',
        'organization'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public static function boot()
    {
        parent::boot();
        self::addGlobalScope(new ActiveScope());
    }

    /**
     * @param mixed $value
     * @param null $field
     * @return \Illuminate\Database\Eloquent\Model|null
     * Отключает глобальный скоуп для путей пользователя
     */
    public function resolveRouteBinding($value, $field = null): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->withoutGlobalScope(ActiveScope::class)->find($value);
    }

    public function receivesBroadcastNotificationsOn(): string
    {
        return 'App.User.' . $this->id;
    }

    public function checkRelations(): bool
    {
        $count = $this->designDocumentations->count()
            + $this->objects->count()
            + $this->contractManagers->count();
        return $count !== 0;
    }

    /** @return array<string,string> */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /** @return array<void> */
    public function getJWTCustomClaims(): array
    {
        return [];
    }

    public function password(): Attribute
    {
        return Attribute::make(
            set: fn ($password) => Hash::make($password)
        );
    }

    public function image(): Attribute
    {
        return Attribute::make(
            get: function ($image) {
                if ($image === null) return null;
                $fileSystem = new FileSystemService();
                return route('href_document', $fileSystem->getDisk($image)->toArray());
            }
        );
    }

    public function settingTables(): HasMany
    {
        return $this->hasMany(SettingTable::class);
    }

    public function documentUsers(): HasMany
    {
        return $this->hasMany(DocumentUser::class);
    }

    public function designDocumentations(): HasMany
    {
        return $this->hasMany(DesignDocumentation::class);
    }

    public function objects(): HasMany
    {
        return $this->hasMany(ObjectModel::class);
    }

    public function contractManagers(): HasMany
    {
        return $this->hasMany(ContractManager::class, 'manager_id')
            ->where('manager_type', ContractManagerTypeEnum::USER->value);
    }

    public function teoReminds(): BelongsToMany
    {
        return $this->belongsToMany(
            ObjectModel::class,
            'teo_reminds',
            'user_id',
            'object_id'
        )->withPivot('notification_days')
            ->withTimestamps();
    }

    public function expertiseReminds(): BelongsToMany
    {
        return $this->belongsToMany(
            ObjectModel::class,
            'expertise_reminds',
            'user_id',
            'object_id'
        )->withPivot('notification_days')
            ->withTimestamps();
    }
}
