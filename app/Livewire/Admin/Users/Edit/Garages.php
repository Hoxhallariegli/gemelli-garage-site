<?php

namespace App\Livewire\Admin\Users\Edit;

use App\Models\User;
use App\Models\Garage;
use App\Models\Role;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Garages extends Component
{
    public User $user;

    // Structure: [garage_id => [role_id1, role_id2]]
    public $garageRoles = [];
    public $primaryGarageId;

    public function mount()
    {
        $this->primaryGarageId = $this->user->tenant_id ?: 1;

        $currentUser = auth()->user();
        if ($currentUser && $currentUser->is_global_admin) {
            $allGarages = Garage::all();
        } else {
            $allGarages = Garage::where('id', $currentUser?->tenant_id)->get();
        }

        // 1. Initialize garages with empty arrays
        foreach ($allGarages as $garage) {
            $this->garageRoles[(int)$garage->id] = [];
        }

        // 2. Load existing access from DB
        $access = DB::table('model_has_roles')
            ->where('model_id', $this->user->id)
            ->where('model_type', get_class($this->user))
            ->get();

        foreach ($access as $row) {
            $gid = (int)$row->tenant_id;
            if ($gid > 0 && isset($this->garageRoles[$gid])) {
                $this->garageRoles[$gid][] = (string)$row->role_id;
            }
        }
    }

    public function updatedGarageRoles()
    {
        $this->updateAccess();
    }

    public function updateAccess()
    {
        $currentUser = auth()->user();

        // 1. Derive selected garage IDs from the garageRoles array keys where values are not empty
        $selectedIds = collect($this->garageRoles)
            ->filter(fn($roles) => !empty($roles))
            ->keys()
            ->map(fn($id) => (int)$id)
            ->toArray();

        // If no garages selected, clear target user's active tenant ID
        if (empty($selectedIds)) {
            $this->primaryGarageId = null;
        } else {
            // Auto-assign the first selected garage as primary if current primary is no longer valid
            if (!$this->primaryGarageId || !in_array((int)$this->primaryGarageId, $selectedIds)) {
                $this->primaryGarageId = $selectedIds[0];
            }
        }

        // 2. Clear ONLY garage-specific roles for the garages currently being edited
        $editableGarageIds = ($currentUser && $currentUser->is_global_admin)
            ? Garage::pluck('id')->toArray()
            : [$currentUser?->tenant_id];

        DB::table('model_has_roles')
            ->where('model_id', $this->user->id)
            ->whereIn('tenant_id', $editableGarageIds)
            ->delete();

        // 3. Assign new roles per garage (preserving UUID strings!)
        foreach ($this->garageRoles as $garageId => $roleIds) {
            if (!empty($roleIds) && in_array((int)$garageId, $selectedIds)) {
                foreach ((array)$roleIds as $roleId) {
                    $roleIdStr = (string)$roleId;
                    if (!empty($roleIdStr)) {
                        DB::table('model_has_roles')->insertOrIgnore([
                            'role_id' => $roleIdStr,
                            'model_id' => $this->user->id,
                            'model_type' => get_class($this->user),
                            'tenant_id' => (int)$garageId
                        ]);
                    }
                }
            }
        }

        // 4. Sync pivot table garage_user for active garage
        if ($currentUser && $currentUser->is_global_admin) {
            $this->user->garages()->sync($selectedIds);
        } else {
            if (!empty($selectedIds)) {
                $this->user->garages()->syncWithoutDetaching($selectedIds);
            }
        }

        // 5. Update Primary Garage
        if ($this->primaryGarageId) {
            $this->user->update(['tenant_id' => $this->primaryGarageId]);
        } else if (!empty($selectedIds)) {
            $this->user->update(['tenant_id' => $selectedIds[0]]);
        } else {
            $this->user->update(['tenant_id' => 1]);
        }

        // 6. FORCE Spatie to forget EVERYTHING about this user's permissions
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // Clear global cache for safety
        \Illuminate\Support\Facades\Cache::flush();

        $this->dispatch('toast', message: 'Akseset te Garazhet u ruajtën me sukses!', type: 'success');
    }

    public function render()
    {
        $currentUser = auth()->user();
        if ($currentUser && $currentUser->is_global_admin) {
            $allGarages = Garage::all();
        } else {
            $allGarages = Garage::where('id', $currentUser?->tenant_id)->get();
        }

        $rolesQuery = Role::query()->whereNotIn('name', ['admin', 'Admin', 'ADMIN']);

        return view('livewire.admin.users.edit.garages', [
            'allGarages' => $allGarages,
            'availableRoles' => $rolesQuery->get()
        ]);
    }
}
