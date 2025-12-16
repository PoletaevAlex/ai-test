<?php

declare(strict_types=1);

namespace App\Http\Resources\Users;

use App\Http\Resources\Roles\RoleResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 */
class UserCurrentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'email'         => $this->email,
            'created_at'    => $this->created_at,
            'role'          => $this->roles->first() ? RoleResource::make($this->roles->first()) : null,
            'roles'         => collect($this->roles->pluck('name')),
            'permissions'   => $this->whenLoaded('permissions') ? $this->getAllPermissions()->pluck('name') : null,
            'interior_number_mango' => $this->interior_number_mango,
            'on_shift'  => $this->on_shift
        ];
    }
}
