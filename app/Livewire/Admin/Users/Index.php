<?php

namespace App\Livewire\Admin\Users;

use App\Services\RoleService;
use App\Services\UserService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public string $filterRole = '';

    #[Url]
    public string $filterStatus = '';

    #[Url]
    public string $sortBy = 'created_at';

    #[Url]
    public string $sortDir = 'desc';

    public int $perPage = 15;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $deletingUserId = null;

    public string $deletingUserName = '';

    public string $successMessage = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('users.view'), 403);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterRole(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function sort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDir = 'asc';
        }

        $this->resetPage();
    }

    #[Computed]
    public function users(): LengthAwarePaginator
    {
        return app(UserService::class)->paginate(
            perPage: $this->perPage,
            search: $this->search ?: null,
            filters: array_filter([
                'role' => $this->filterRole ?: null,
                'status' => $this->filterStatus ?: null,
            ]),
            sortBy: $this->sortBy,
            sortDir: $this->sortDir,
        );
    }

    #[Computed]
    public function allRoles(): Collection
    {
        return app(RoleService::class)->getAll();
    }

    public function openCreateForm(): void
    {
        abort_unless(auth()->user()?->can('users.create'), 403);
        $this->dispatch('open-user-form', userId: null);
    }

    public function openEditForm(int $userId): void
    {
        abort_unless(auth()->user()?->can('users.edit'), 403);
        $this->dispatch('open-user-form', userId: $userId);
    }

    public function confirmDelete(int $userId, string $name): void
    {
        abort_unless(auth()->user()?->can('users.delete'), 403);
        $this->deletingUserId = $userId;
        $this->deletingUserName = $name;
        $this->showDeleteModal = true;
    }

    public function deleteUser(): void
    {
        abort_unless(auth()->user()?->can('users.delete'), 403);

        if ($this->deletingUserId) {
            app(UserService::class)->deleteUser($this->deletingUserId);
        }

        $this->deletingUserId = null;
        $this->deletingUserName = '';
        $this->showDeleteModal = false;
        $this->successMessage = 'User deleted successfully.';
        $this->resetPage();
    }

    public function cancelDelete(): void
    {
        $this->deletingUserId = null;
        $this->deletingUserName = '';
        $this->showDeleteModal = false;
    }

    #[On('user-saved')]
    public function onUserSaved(string $message = ''): void
    {
        $this->successMessage = $message;
        unset($this->users); // invalidate computed cache
    }

    public function dismissMessage(): void
    {
        $this->successMessage = '';
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.users.index')
            ->layout('layouts.app');
    }
}
