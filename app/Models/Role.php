<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'display_name',
        'description',
        'permissions',
        'is_super_admin',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_super_admin' => 'boolean',
    ];

    /**
     * Users that belong to this role.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Whether this role grants the given permission.
     * Super-admin roles are granted everything.
     */
    public function hasPermission(string $permission): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        return in_array($permission, $this->permissions ?? [], true);
    }

    /**
     * The super-admin role (the protected, all-access role).
     */
    public static function superAdmin(): ?self
    {
        return static::where('is_super_admin', true)->first();
    }
}
