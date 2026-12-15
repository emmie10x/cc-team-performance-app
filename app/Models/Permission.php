<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permission extends Model
{
    protected $fillable = [
        'key', 'module', 'label', 'description', 'allowed_roles', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'allowed_roles' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function rolePermissions(): HasMany
    {
        return $this->hasMany(RolePermission::class);
    }

    public function userOverrides(): HasMany
    {
        return $this->hasMany(UserPermissionOverride::class);
    }
}
