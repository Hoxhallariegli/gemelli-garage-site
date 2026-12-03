<?php

declare(strict_types=1);

namespace App\Livewire\Admin\Users\Edit;

use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Roles extends Component
{
    public User $user;

    /**
     * @var Collection<int, Role>
     */
    public Collection $roles;

    /**
     * @var array<int>
     */
    public array $roleSelections = [];

    public function mount(): void
    {
        $this->roles = Role::orderby('name')->get();
        if (function_exists('setPermissionsTeamId')) {
            setPermissionsTeamId($this->user->tenant_id ?: 1);
        }
        $this->roleSelections = $this->user->roles->pluck('id')->map(fn($id) => (int)$id)->toArray();
    }

    public function render(): View
    {
        return view('livewire.admin.users.edit.roles');
    }

    public function update(): bool
    {
        $adminRole = Role::whereIn('name', ['Admin', 'admin', 'ADMIN'])->first();

        // if admin role is not in array
        if ($adminRole && ! in_array(needle: (int)$adminRole->id, haystack: array_map('intval', $this->roleSelections), strict: true)) {
            $adminRolesCount = User::whereHas('roles', function($q) use ($adminRole) {
                $q->where('roles.id', $adminRole->id);
            })->count();

            // when there is only 1 admin role alert user and stop
            if ($adminRolesCount === 1 && $this->user->roles->pluck('id')->contains($adminRole->id)) {
                $this->dispatch('toast', message: 'Të paktën 1 përdorues duhet të mbetet me rolin Admin!', type: 'error');

                return false;
            }
        }

        $this->syncRoles();

        return true;
    }

    protected function syncRoles(): void
    {
        // Filter roleSelections to only include IDs that actually exist in the database table
        $validRoleIds = Role::whereIn('id', array_map('intval', $this->roleSelections))->pluck('id')->toArray();

        $adminRole = Role::whereIn('name', ['Admin', 'admin', 'ADMIN'])->first();
        $adminRoleId = $adminRole ? $adminRole->id : null;

        $tenantId = $this->user->tenant_id ?: 1;

        $rolesWithPivot = collect($validRoleIds)->mapWithKeys(function ($roleId) use ($tenantId, $adminRoleId) {
            $tId = ($adminRoleId && (int)$roleId === (int)$adminRoleId) ? 0 : $tenantId;
            return [
                (int)$roleId => ['tenant_id' => $tId]
            ];
        })->toArray();

        $this->user->roles()->sync($rolesWithPivot);

        if ($tenantId) {
            $this->user->garages()->syncWithoutDetaching([$tenantId]);
        }

        if (function_exists('app')) {
            app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        }

        add_user_log([
            'title' => 'updated '.$this->user->name."'s roles",
            'reference_id' => $this->user->id,
            'link' => route('admin.users.edit', ['user' => $this->user->id]),
            'section' => 'Users',
            'type' => 'Update',
        ]);

        $this->dispatch('toast', message: 'Rolet u përditësuan me sukses!', type: 'success');
    }
}
