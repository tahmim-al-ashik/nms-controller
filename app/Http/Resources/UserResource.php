<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'username'  => $this->username,
            'email'     => $this->email,
            'mobile'    => $this->mobile_number,
            'whatsapp'  => $this->whatsapp_number,
            'is_active' => (bool) $this->is_active,

            'roles'       => $this->getRoleNames()->values(),
            'permissions' => $this->getAllPermissions()->pluck('name')->values(),

            // Keep relations light for mobile (IDs only)
            'ministries'  => method_exists($this, 'ministries') && $this->relationLoaded('ministries')
                ? $this->ministries->pluck('id')
                : [],
        ];
    }
}
