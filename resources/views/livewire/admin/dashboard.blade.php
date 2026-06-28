<div class="flex h-full w-full flex-1 flex-col gap-6 p-6">

    <flux:heading size="xl" level="1">Admin Dashboard</flux:heading>
    <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
        Overview of your application.
    </flux:text>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Users</flux:text>
            <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">{{ $totalUsers }}</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Roles</flux:text>
            <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">{{ $totalRoles }}</p>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <flux:text class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Administrators</flux:text>
            <p class="mt-2 text-3xl font-bold text-zinc-900 dark:text-white">{{ $adminCount }}</p>
        </div>

    </div>

    <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading size="lg" level="2" class="mb-4">Quick Access</flux:heading>
        <div class="flex flex-wrap gap-3">
            @can('roles.manage')
            <flux:button href="{{ route('admin.roles.index') }}" wire:navigate>
                Roles &amp; Permissions
            </flux:button>
            @endcan
            @can('settings.manage')
            <flux:button href="{{ route('appearance.edit') }}" wire:navigate>
                Settings
            </flux:button>
            @endcan
        </div>
    </div>

</div>
