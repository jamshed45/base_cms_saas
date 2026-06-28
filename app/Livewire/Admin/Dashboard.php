<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Dashboard extends Component
{
    public int $totalUsers;
    public int $totalRoles;
    public int $adminCount;

    public function mount(): void
    {
        $this->totalUsers = User::count();
        $this->totalRoles = Role::count();
        $this->adminCount = User::role('admin')->count();
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.admin.dashboard')
            ->layout('layouts.app');
    }
}
