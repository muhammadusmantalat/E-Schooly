<?php

namespace App\Models;

use App\Support\SchoolPermissions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'school_id',
        'country',
        'currency',
        'role',
        'permissions',
        'status',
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
            'permissions' => 'array',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function createdSchoolClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'created_by');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    public function todos(): HasMany
    {
        return $this->hasMany(Todo::class);
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class, 'created_by');
    }

    public function issuedCertificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'issued_by');
    }

    public function isSuperAdmin(): bool
    {
        return ($this->role ?? 'super_admin') === 'super_admin';
    }

    public function isSubAdmin(): bool
    {
        return $this->role === 'sub_admin';
    }

    public function isActive(): bool
    {
        return ($this->status ?? 'active') === 'active';
    }

    /**
     * Whether the admin has any access to a module (for sidebar visibility).
     */
    public function canAccessModule(string $module): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Sub-admins are school-panel staff only — never settings / owner tools
        if (in_array($module, ['settings', 'settings_hub', 'school_info', 'sessions', 'sub_admins'], true)) {
            return false;
        }

        if ($module === 'dashboard') {
            return true;
        }

        $perms = $this->permissions[$module] ?? [];

        return is_array($perms) && count($perms) > 0;
    }

    /**
     * Check a specific ability on a module: view|create|edit|delete|stats|full
     */
    public function canDo(string $module, string $ability = 'view'): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (in_array($module, ['settings', 'settings_hub', 'school_info', 'sessions', 'sub_admins'], true)) {
            return false;
        }

        if ($module === 'dashboard' && $ability === 'view') {
            return true;
        }

        $perms = $this->permissions[$module] ?? [];
        if (! is_array($perms) || $perms === []) {
            return false;
        }

        if (in_array('full', $perms, true)) {
            return true;
        }

        return match ($ability) {
            'view' => $this->permsAllowView($perms),
            'create' => $this->permsAllowCreate($perms),
            'edit' => $this->permsAllowEdit($perms),
            'delete' => $this->permsAllowDelete($perms),
            'stats' => in_array('stats', $perms, true) || $this->permsAllowView($perms),
            default => in_array($ability, $perms, true),
        };
    }

    public function canAccessRoute(?string $routeName, string $method = 'GET'): bool
    {
        $module = SchoolPermissions::moduleForRoute($routeName);

        if ($module === null) {
            return $this->isSuperAdmin();
        }

        $ability = SchoolPermissions::abilityForRequest($method, $routeName);

        return $this->canDo($module, $ability);
    }

    /** @param  array<int, string>  $perms */
    protected function permsAllowView(array $perms): bool
    {
        return (bool) array_intersect($perms, [
            'view', 'full', 'add', 'edit', 'delete', 'add_edit', 'add_edit_delete', 'stats',
        ]);
    }

    /** @param  array<int, string>  $perms */
    protected function permsAllowCreate(array $perms): bool
    {
        return (bool) array_intersect($perms, ['full', 'add', 'add_edit', 'add_edit_delete']);
    }

    /** @param  array<int, string>  $perms */
    protected function permsAllowEdit(array $perms): bool
    {
        return (bool) array_intersect($perms, ['full', 'edit', 'add_edit', 'add_edit_delete']);
    }

    /** @param  array<int, string>  $perms */
    protected function permsAllowDelete(array $perms): bool
    {
        return (bool) array_intersect($perms, ['full', 'delete', 'add_edit_delete']);
    }
}
