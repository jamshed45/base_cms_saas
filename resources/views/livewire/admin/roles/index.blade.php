<div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl" level="1">Roles &amp; Permissions</flux:heading>
            <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
                Manage roles and their assigned permissions.
            </flux:text>
        </div>
        @can('roles.manage')
        <flux:button wire:click="openCreateModal" variant="primary" icon="plus">
            New Role
        </flux:button>
        @endcan
    </div>

    {{-- Flash message --}}
    @if (session('status'))
    <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-300">
        {{ session('status') }}
    </div>
    @endif

    {{-- Search --}}
    <div class="flex items-center gap-3">
        <flux:input
            wire:model.live.debounce.300ms="search"
            placeholder="Search roles..."
            icon="magnifying-glass"
            class="max-w-xs"
        />
    </div>

    {{-- Roles Table --}}
    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
            <thead class="bg-zinc-50 dark:bg-zinc-800">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        Role Name
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        Permissions
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        Users
                    </th>
                    <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-900">
                @forelse ($this->roles as $role)
                <tr class="transition-colors hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                    <td class="px-6 py-4">
                        <span class="font-medium text-zinc-900 capitalize dark:text-white">{{ $role->name }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @forelse ($role->permissions->take(4) as $permission)
                            <flux:badge size="sm" color="blue">{{ $permission->name }}</flux:badge>
                            @empty
                            <flux:text class="text-xs text-zinc-400">No permissions</flux:text>
                            @endforelse
                            @if ($role->permissions->count() > 4)
                            <flux:badge size="sm" color="zinc">+{{ $role->permissions->count() - 4 }} more</flux:badge>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-zinc-600 dark:text-zinc-400">
                        {{ $role->users_count ?? 0 }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            @can('roles.manage')
                            <flux:button
                                wire:click="openEditModal({{ $role->id }})"
                                size="sm"
                                variant="ghost"
                                icon="pencil"
                            >
                                Edit
                            </flux:button>
                            @if ($role->name !== 'admin')
                            <flux:button
                                wire:click="deleteRole({{ $role->id }})"
                                wire:confirm="Delete role '{{ $role->name }}'? This cannot be undone."
                                size="sm"
                                variant="danger"
                                icon="trash"
                            >
                                Delete
                            </flux:button>
                            @endif
                            @endcan
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-sm text-zinc-500 dark:text-zinc-400">
                        No roles found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div>
        {{ $this->roles->links() }}
    </div>

    {{-- Create / Edit Modal --}}
    <flux:modal wire:model="showModal" class="w-full max-w-lg">
        <div class="space-y-6">

            <div>
                <flux:heading size="lg">
                    {{ $editingRoleId ? 'Edit Role' : 'Create Role' }}
                </flux:heading>
                <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
                    {{ $editingRoleId ? 'Update the role name and its permissions.' : 'Define a new role and assign permissions.' }}
                </flux:text>
            </div>

            {{-- Role Name --}}
            <flux:field>
                <flux:label>Role Name</flux:label>
                <flux:input
                    wire:model="roleName"
                    placeholder="e.g. editor"
                    autofocus
                />
                @error('roleName')
                <flux:error>{{ $message }}</flux:error>
                @enderror
            </flux:field>

            {{-- Permissions --}}
            <flux:field>
                <flux:label>Permissions</flux:label>
                <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach ($this->allPermissions as $permission)
                    <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-zinc-200 px-3 py-2 transition-colors hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">
                        <flux:checkbox
                            wire:model="selectedPermissions"
                            value="{{ $permission->name }}"
                        />
                        <span class="text-sm text-zinc-700 dark:text-zinc-300">{{ $permission->name }}</span>
                    </label>
                    @endforeach
                </div>
                @error('selectedPermissions')
                <flux:error>{{ $message }}</flux:error>
                @enderror
            </flux:field>

            {{-- Actions --}}
            <div class="flex justify-end gap-3">
                <flux:button wire:click="closeModal" variant="ghost">
                    Cancel
                </flux:button>
                <flux:button wire:click="saveRole" variant="primary">
                    {{ $editingRoleId ? 'Update Role' : 'Create Role' }}
                </flux:button>
            </div>

        </div>
    </flux:modal>

</div>
