<?php

namespace App\Livewire\Admin\Users;

use App\Enums\UserStatusEnum;
use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class Form extends Component
{
    public bool $showModal = false;

    #[Locked]
    public ?int $editingUserId = null;

    // Form fields
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $passwordConfirmation = '';
    public string $role = '';
    public string $status = 'active';

    #[On('open-user-form')]
    public function openForm(?int $userId = null): void
    {
        $this->resetForm();

        if ($userId) {
            $user = app(UserService::class)->findUser($userId);

            if (! $user) {
                return;
            }

            $this->editingUserId = $userId;
            $this->name = $user->name;
            $this->email = $user->email;
            $this->role = $user->roles->first()?->name ?? '';
            $this->status = $user->status instanceof UserStatusEnum
                ? $user->status->value
                : ($user->status ?? 'active');
        }

        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate($this->validationRules());

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'password' => $this->password ?: null,
            'role' => $this->role,
            'status' => $this->status,
        ];

        if ($this->editingUserId) {
            abort_unless(auth()->user()?->can('users.edit'), 403);
            app(UserService::class)->updateUser($this->editingUserId, $data);
            $message = "User \"{$this->name}\" updated successfully.";
        } else {
            abort_unless(auth()->user()?->can('users.create'), 403);
            app(UserService::class)->createUser($data);
            $message = "User \"{$this->name}\" created successfully.";
        }

        $this->showModal = false;
        $this->resetForm();
        $this->dispatch('user-saved', message: $message);
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    #[Computed]
    public function roles(): Collection
    {
        return app(RoleService::class)->getAll();
    }

    #[Computed]
    public function statusOptions(): array
    {
        return UserStatusEnum::options();
    }

    private function validationRules(): array
    {
        $emailRule = $this->editingUserId
            ? Rule::unique('users', 'email')->ignore($this->editingUserId)->withoutTrashed()
            : Rule::unique('users', 'email')->withoutTrashed();

        $passwordRules = $this->editingUserId
            ? ['nullable', 'string', 'min:8', 'same:passwordConfirmation']
            : ['required', 'string', 'min:8', 'same:passwordConfirmation'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $emailRule],
            'password' => $passwordRules,
            'role' => ['required', 'string', 'exists:roles,name'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    private function resetForm(): void
    {
        $this->editingUserId = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->passwordConfirmation = '';
        $this->role = '';
        $this->status = 'active';
        $this->resetValidation();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.users.form');
    }
}
