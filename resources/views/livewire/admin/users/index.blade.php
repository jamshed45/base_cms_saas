<div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

    {{-- Page Header --}}
    <div class="flex items-start justify-between">
        <div>
            <flux:heading size="xl" level="1">Users</flux:heading>
            <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
                Manage user accounts, roles, and access.
            </flux:text>
        </div>
        @can('users.create')
        <flux:button wire:click="openCreateForm" variant="primary" icon="plus">
            New User
        </flux:button>
        @endcan
    </div>

    {{-- Success message --}}
    @if ($successMessage)
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => { show = false; $wire.dismissMessage() }, 4000)"
        class="flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-700 dark:bg-green-900/30 dark:text-green-300"
    >
        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        {{ $successMessage }}
    </div>
    @endif

    {{-- Filters --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <flux:input
            wire:model.live.debounce.300ms="search"
            placeholder="Search name or email…"
            icon="magnifying-glass"
            class="w-full sm:max-w-xs"
        />

        <flux:select wire:model.live="filterRole" class="sm:w-44">
            <flux:select.option value="">All Roles</flux:select.option>
            @foreach ($this->allRoles as $role)
            <flux:select.option value="{{ $role->name }}">{{ ucfirst($role->name) }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="filterStatus" class="sm:w-44">
            <flux:select.option value="">All Statuses</flux:select.option>
            <flux:select.option value="active">Active</flux:select.option>
            <flux:select.option value="inactive">Inactive</flux:select.option>
        </flux:select>

        @if ($search || $filterRole || $filterStatus)
        <flux:button wire:click="$set('search', ''); $set('filterRole', ''); $set('filterStatus', '')" variant="ghost" size="sm">
            Clear filters
        </flux:button>
        @endif
    </div>

    {{-- Users Table --}}
    <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
        <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
            <thead class="bg-zinc-50 dark:bg-zinc-800">
                <tr>
                    @php
                        $th = fn(string $col, string $label) =>
                            '<th class="px-4 py-3 text-left">'
                            . '<button wire:click="sort(\'' . $col . '\')" class="flex items-center gap-1 text-xs font-medium uppercase tracking-wider text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white">'
                            . $label
                            . ($sortBy === $col
                                ? ($sortDir === 'asc' ? ' <span>↑</span>' : ' <span>↓</span>')
                                : ' <span class="opacity-30">↕</span>')
                            . '</button></th>';
                    @endphp
                    {!! $th('id', 'ID') !!}
                    {!! $th('name', 'Name') !!}
                    {!! $th('email', 'Email') !!}
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Roles</th>
                    {!! $th('status', 'Status') !!}
                    {!! $th('created_at', 'Joined') !!}
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200 bg-white dark:divide-zinc-700 dark:bg-zinc-900">
                @forelse ($this->users as $user)
                <tr class="transition-colors hover:bg-zinc-50 dark:hover:bg-zinc-800/50" wire:key="user-{{ $user->id }}">

                    <td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $user->id }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <flux:avatar :name="$user->name" :initials="$user->initials()" size="sm" />
                            <span class="text-sm font-medium text-zinc-900 dark:text-white">{{ $user->name }}</span>
                        </div>
                    </td>

                    <td class="px-4 py-3 text-sm text-zinc-600 dark:text-zinc-300">
                        {{ $user->email }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            @forelse ($user->roles as $role)
                            <flux:badge size="sm" color="blue">{{ ucfirst($role->name) }}</flux:badge>
                            @empty
                            <flux:text class="text-xs text-zinc-400">—</flux:text>
                            @endforelse
                        </div>
                    </td>

                    <td class="px-4 py-3">
                        <flux:badge size="sm" :color="$user->status?->color() ?? 'zinc'">
                            {{ $user->status?->label() ?? 'Unknown' }}
                        </flux:badge>
                    </td>

                    <td class="px-4 py-3 text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $user->created_at->format('d M Y') }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-1">
                            @can('users.edit')
                            <flux:button
                                wire:click="openEditForm({{ $user->id }})"
                                size="sm"
                                variant="ghost"
                                icon="pencil"
                                title="Edit user"
                            />
                            @endcan

                            @can('users.delete')
                            @if (auth()->id() !== $user->id)
                            <flux:button
                                wire:click="confirmDelete({{ $user->id }}, '{{ addslashes($user->name) }}')"
                                size="sm"
                                variant="ghost"
                                icon="trash"
                                class="text-red-500 hover:text-red-700"
                                title="Delete user"
                            />
                            @endif
                            @endcan
                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center gap-2">
                            <svg class="h-10 w-10 text-zinc-300 dark:text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <flux:text class="text-zinc-400">No users found.</flux:text>
                            @can('users.create')
                            <flux:button wire:click="openCreateForm" size="sm" variant="ghost" class="mt-1">
                                Create the first user
                            </flux:button>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($this->users->hasPages())
    <div>{{ $this->users->links() }}</div>
    @endif

    {{-- Delete Confirmation Modal --}}
    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="space-y-4">
            <div>
                <flux:heading size="lg">Delete User</flux:heading>
                <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
                    Are you sure you want to delete
                    <strong class="text-zinc-900 dark:text-white">{{ $deletingUserName }}</strong>?
                    The account will be soft-deleted and can be restored.
                </flux:text>
            </div>
            <div class="flex justify-end gap-3">
                <flux:button wire:click="cancelDelete" variant="ghost">Cancel</flux:button>
                <flux:button wire:click="deleteUser" variant="danger" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="deleteUser">Delete</span>
                    <span wire:loading wire:target="deleteUser">Deleting…</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Embed Form component — listens for open-user-form event --}}
    <livewire:admin.users.form />

</div>
