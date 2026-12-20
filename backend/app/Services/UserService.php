<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\ListFilters;
use App\DTOs\UserData;
use App\Enums\AuditAction;
use App\Enums\Role;
use App\Enums\UserStatus;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class UserService
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /** @return LengthAwarePaginator<int, User> */
    public function paginate(ListFilters $filters): LengthAwarePaginator
    {
        return User::query()
            ->with('roles:id,name')
            ->when($filters->search, function ($q, string $s): void {
                $like = '%'.addcslashes($s, '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like));
            })
            ->latest()
            ->paginate($filters->perPage);
    }

    public function create(UserData $data, User $actor): User
    {
        $this->guardRoleAssignment($actor, $data->roles);

        return DB::transaction(function () use ($data): User {
            $user = new User([
                'name' => $data->name,
                'email' => $data->email,
                'password' => $data->password,
            ]);
            $user->status = $data->status;
            $user->save();
            $user->syncRoles($this->roleNames($data->roles));

            $this->audit->log(AuditAction::Created, $user, null, [
                'email' => $user->email,
                'roles' => $this->roleNames($data->roles),
            ]);

            return $user->load('roles');
        });
    }

    public function update(User $user, UserData $data, User $actor): User
    {
        $this->guardRoleAssignment($actor, $data->roles);

        if ($user->is($actor) && ! $this->sameRoles($user, $data->roles)) {
            throw new AuthorizationException('You cannot change your own roles.');
        }

        if ($user->is($actor) && $data->status !== UserStatus::Active) {
            throw new AuthorizationException('You cannot suspend your own account.');
        }

        return DB::transaction(function () use ($user, $data): User {
            $user->fill(['name' => $data->name, 'email' => $data->email]);
            if ($data->password !== null) {
                $user->password = $data->password;
            }
            $user->status = $data->status;
            $user->save();
            $this->audit->logChanges(AuditAction::Updated, $user);

            $oldRoles = $user->getRoleNames()->all();
            $newRoles = $this->roleNames($data->roles);
            if ($oldRoles != $newRoles) {
                $user->syncRoles($newRoles);
                $this->audit->log(AuditAction::RolesChanged, $user, ['roles' => $oldRoles], ['roles' => $newRoles]);
            }

            return $user->load('roles');
        });
    }

    public function delete(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $user->delete();
            $this->audit->log(AuditAction::Deleted, $user);
        });
    }

    /**
     * Prevent privilege escalation: only a super admin may grant the
     * super admin or admin role.
     *
     * @param  list<Role>  $roles
     */
    private function guardRoleAssignment(User $actor, array $roles): void
    {
        $privileged = array_intersect($this->roleNames($roles), [Role::SuperAdmin->value, Role::Admin->value]);

        if ($privileged !== [] && ! $actor->isSuperAdmin()) {
            throw new AuthorizationException('Only a super admin can assign this role.');
        }
    }

    /** @param list<Role> $roles */
    private function sameRoles(User $user, array $roles): bool
    {
        $current = $user->getRoleNames()->sort()->values()->all();
        $wanted = collect($this->roleNames($roles))->sort()->values()->all();

        return $current === $wanted;
    }

    /**
     * @param  list<Role>  $roles
     * @return list<string>
     */
    private function roleNames(array $roles): array
    {
        return array_values(array_unique(array_map(static fn (Role $r): string => $r->value, $roles)));
    }
}
