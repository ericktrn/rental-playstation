<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'role_id',
        'identity_number',
        'address',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function hasRole(string|array $roleSlugs): bool
    {
        $slug = $this->role?->slug;
        if (! $slug) {
            return false;
        }

        if (is_array($roleSlugs)) {
            return in_array($slug, $roleSlugs, true);
        }

        return $slug === $roleSlugs;
    }

    public function hasPermission(string $permissionSlug): bool
    {
        $role = $this->role()->with('permissions')->first();
        if (! $role) {
            return false;
        }

        if ($role->slug === 'super_admin') {
            return true;
        }

        return $role->permissions->contains('slug', $permissionSlug);
    }
}
