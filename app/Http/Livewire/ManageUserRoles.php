<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Filament\Notifications\Notification;

class ManageUserRoles extends Component
{
    public $users;
    public $selectedUser;
    public $selectedRole;
    public $availableRoles;
    public $permissions = [];

    public function mount()
    {
        /* abort_unless(auth()->user()->can('view_any_bon:pipe'), 403); */
        $this->refreshData();
    }

    public function refreshData()
    {
        $this->users = User::with(['roles', 'permissions'])->get();
        $this->availableRoles = Role::all()->pluck('name', 'id');
        $this->permissions = Permission::all()->pluck('name', 'id');
    }

    public function assignRole()
    {
        $this->validate([
            'selectedUser' => 'required|exists:users,id',
            'selectedRole' => 'required|exists:roles,id'
        ]);

        try {
            $user = User::findOrFail($this->selectedUser);

            // Hapus semua role dan permission sebelumnya
            $user->roles()->detach();
            $user->permissions()->detach();

            // Assign role baru
            $user->assignRole(Role::find($this->selectedRole));

            // Clear cache
            app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

            $this->refreshData();

            Notification::make()
                ->title('Role Updated')
                ->body('Role berhasil diperbarui')
                ->success()
                ->send();

        } catch (\Exception $e) {
            Notification::make()
                ->title('Error')
                ->body('Gagal update role: '.$e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function render()
    {
        return view('livewire.manage-user-roles');
    }
}