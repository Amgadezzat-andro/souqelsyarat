<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /*
     |--------------------------------------------------------------------------
     | Roles & Permissions
     |--------------------------------------------------------------------------
     */

    /**
     * The role assigned to this user.
     */
    public function role()
    {
        return $this->belongsTo(\App\Models\Role::class);
    }

    /**
     * Whether the user's role grants the given permission.
     */
    public function hasPermission(string $permission): bool
    {
        return $this->role ? $this->role->hasPermission($permission) : false;
    }

    /**
     * Whether the user holds the super-admin role.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role?->is_super_admin === true;
    }

    /**
     * Whether the user has any admin role (can reach the CMS).
     */
    public function isAdmin(): bool
    {
        return $this->role_id !== null;
    }
}
