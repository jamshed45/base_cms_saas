<div>
    <flux:modal wire:model="showModal" class="w-full max-w-lg">
        <div class="space-y-6">

            {{-- Modal Header --}}
            <div>
                <flux:heading size="lg">
                    {{ $editingUserId ? 'Edit User' : 'Create User' }}
                </flux:heading>
                <flux:text class="mt-1 text-zinc-500 dark:text-zinc-400">
                    {{ $editingUserId ? 'Update the user details below.' : 'Fill in the details to create a new account.' }}
                </flux:text>
            </div>

            {{-- Name --}}
            <flux:field>
                <flux:label>Full Name</flux:label>
                <flux:input
                    wire:model="name"
                    placeholder="Jane Smith"
                    autofocus
                />
                @error('name')
                <flux:error>{{ $message }}</flux:error>
                @enderror
            </flux:field>

            {{-- Email --}}
            <flux:field>
                <flux:label>Email Address</flux:label>
                <flux:input
                    wire:model="email"
                    type="email"
                    placeholder="jane@example.com"
                />
                @error('email')
                <flux:error>{{ $message }}</flux:error>
                @enderror
            </flux:field>

            {{-- Password --}}
            <flux:field>
                <flux:label>
                    Password
                    @if ($editingUserId)
                    <span class="ml-1 text-xs font-normal text-zinc-400">(leave blank to keep current)</span>
                    @endif
                </flux:label>
                <flux:input
                    wire:model="password"
                    type="password"
                    placeholder="{{ $editingUserId ? 'New password (optional)' : 'Minimum 8 characters' }}"
                    viewable
                />
                @error('password')
                <flux:error>{{ $message }}</flux:error>
                @enderror
            </flux:field>

            {{-- Password Confirmation --}}
            @if (!$editingUserId || $password)
            <flux:field>
                <flux:label>Confirm Password</flux:label>
                <flux:input
                    wire:model="passwordConfirmation"
                    type="password"
                    placeholder="Repeat password"
                    viewable
                />
            </flux:field>
            @endif

            {{-- Role & Status side by side --}}
            <div class="grid grid-cols-2 gap-4">

                <flux:field>
                    <flux:label>Role</flux:label>
                    <flux:select wire:model="role">
                        <flux:select.option value="" disabled>Select role…</flux:select.option>
                        @foreach ($this->roles as $r)
                        <flux:select.option value="{{ $r->name }}">{{ ucfirst($r->name) }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('role')
                    <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

                <flux:field>
                    <flux:label>Status</flux:label>
                    <flux:select wire:model="status">
                        @foreach ($this->statusOptions as $option)
                        <flux:select.option value="{{ $option['value'] }}">{{ $option['label'] }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('status')
                    <flux:error>{{ $message }}</flux:error>
                    @enderror
                </flux:field>

            </div>

            {{-- Actions --}}
            <div class="flex justify-end gap-3 border-t border-zinc-200 pt-4 dark:border-zinc-700">
                <flux:button wire:click="closeModal" variant="ghost">
                    Cancel
                </flux:button>
                <flux:button
                    wire:click="save"
                    variant="primary"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove wire:target="save">
                        {{ $editingUserId ? 'Update User' : 'Create User' }}
                    </span>
                    <span wire:loading wire:target="save">Saving…</span>
                </flux:button>
            </div>

        </div>
    </flux:modal>
</div>
