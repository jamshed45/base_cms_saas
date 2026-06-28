<?php

namespace App\Livewire\Admin\Roles;

use App\Services\RoleService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public int $perPage = 10;

    public bool $showModal = false;

    #[Locked]
    public ?int $editingRoleId = null;

    public string $roleName = '';
    public array $selectedPermissions = [];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function roles(): LengthAwarePaginator
    {
        return app(RoleService::class)->paginate($this->perPage, $this->search ?: null);
    }

    #[Computed]
    public function allPermissions(): Collection
    {
        return app(RoleService::class)->getAllPermissions();
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal(int $roleId): void
    {
        $role = app(RoleService::class)->find($roleId);

        if (! $role) {
            return;
        }

        $this->editingRoleId = $roleId;
        $this->roleName = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
        $this->showModal = true;
    }

    public function saveRole(): void
    {
        $this->validate([
            'roleName' => [
                'required',
                'string',
                'max:100',
                $this->editingRoleId
                    ? Rule::unique('roles', 'name')->ignore($this->editingRoleId)
                    : Rule::unique('roles', 'name'),
            ],
            'selectedPermissions' => ['array'],
            'selectedPermissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $data = [
            'name' => $this->roleName,
            'permissions' => $this->selectedPermissions,
        ];

        if ($this->editingRoleId) {
            app(RoleService::class)->updateRole($this->editingRoleId, $data);
            $message = 'Role updated successfully.';
        } else {
            app(RoleService::class)->createRole($data);
            $message = 'Role created successfully.';
        }

        $this->resetForm();
        $this->showModal = false;

        session()->flash('status', $message);
    }

    public function deleteRole(int $roleId): void
    {
        app(RoleService::class)->deleteRole($roleId);

        $this->resetPage();

        session()->flash('status', 'Role deleted successfully.');
    }

    public function closeModal(): void
    {
        $this->resetForm();
        $this->showModal = false;
    }

    private function resetForm(): void
    {
        $this->editingRoleId = null;
        $this->roleName = '';
        $this->selectedPermissions = [];
        $this->resetValidation();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.roles.index')
            ->layout('layouts.app');
    }
}
