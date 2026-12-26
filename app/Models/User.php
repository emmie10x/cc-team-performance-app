<?php

namespace App\Models;

use App\Models\Team;
use App\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Services\AccessPermissionService;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'is_active',
    'counsellor_id',
])]
#[Hidden([
    'password',
    'remember_token',
])]
class User extends Authenticatable
{
    /**
     * @use HasFactory<UserFactory>
     */
    use HasFactory, Notifiable;

    /**
     * User's linked counsellor profile.
     */
    public function counsellor(): BelongsTo
    {
        return $this->belongsTo(Counsellor::class);
    }

    /**
     * Teams assigned to this user.
     *
     * Used for Admin/TL, MIS and QA users,
     * who may have access to multiple teams.
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class);
    }

    /**
     * Check whether the user is a Super Admin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SUPER_ADMIN;
    }

    /**
     * Check whether the user is an Admin / TL.
     */
    public function isAdmin(): bool
    {
        return $this->role === UserRole::ADMIN;
    }

    /**
     * Check whether the user is MIS.
     */
    public function isMis(): bool
    {
        return $this->role === UserRole::MIS;
    }

    /**
     * Check whether the user is a Counsellor.
     */
    public function isCounsellor(): bool
    {
        return $this->role === UserRole::COUNSELLOR;
    }

    /**
     * Check whether the user has access to a specific team.
     *
     * Super Admins automatically have access to every team.
     */
    public function hasTeamAccess(int $teamId): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return in_array($teamId, $this->accessibleTeamIds(), true);
    }

    /**
     * Get the IDs of all teams the user can access.
     *
     * Super Admins receive all team IDs.
     */
    public function accessibleTeamIds(): array
    {
        if ($this->isSuperAdmin()) {
            return Team::query()
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        // A Counsellor's team is held on the linked Counsellor profile, not
        // in team_user. Only expose that existing team when an additional
        // team-scoped functional group has been explicitly granted.
        if ($this->isCounsellor()) {
            $hasTeamScopedGroup = $this->functionalAccessGroups()
                ->whereIn('group_key', [
                    'management_oversight',
                    'team_leadership',
                    'quality_assurance',
                    'mis_operations',
                ])
                ->exists();

            if (! $hasTeamScopedGroup) {
                return [];
            }

            $teamId = $this->counsellor()
                ->where('is_active', true)
                ->value('team_id');

            return $teamId ? [(int) $teamId] : [];
        }

        return $this->teams()
            ->pluck('teams.id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'session_version' => 'integer',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'role' => UserRole::class,
        ];
    }

    /** Historical login sessions for this account. */
    public function loginSessions(): HasMany
    {
        return $this->hasMany(UserLoginSession::class, 'user_id');
    }

    /** Permission overrides assigned directly to this account. */
    public function permissionOverrides(): HasMany
    {
        return $this->hasMany(UserPermissionOverride::class, 'user_id');
    }

    /** Functional access bundles assigned independently of the login role. */
    public function functionalAccessGroups(): HasMany
    {
        return $this->hasMany(UserFunctionalAccessGroup::class, 'user_id');
    }

    /** Access changes that target this account. */
    public function accessAuditLogs(): HasMany
    {
        return $this->hasMany(AccessAuditLog::class, 'target_user_id');
    }

    /** Check a granular permission using role defaults, functional groups and individual overrides. */
    public function canAccessPermission(string $permissionKey): bool
    {
        return app(AccessPermissionService::class)->can($this, $permissionKey);
    }

    /**
 * Daily application counts entered by this user.
 */
public function dailyApplicationCountsEntered(): HasMany
{
    return $this->hasMany(
        DailyApplicationCount::class,
        'entered_by'
    );
}
}