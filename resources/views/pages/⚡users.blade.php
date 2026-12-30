<?php

use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\Component;
use App\Models\User;
use App\Role;
use Flux\Flux;

new #[Title('Users')] class extends Component {
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function users()
    {
        return User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->orderBy('name')
            ->paginate(10);
    }

    /**
     * Give a user another role, or no access with an empty role. Super admins cannot be made or changed here.
     */
    public function changeRole(int $userId, string $role): void
    {
        $user = User::findOrFail($userId);
        $newRole = Role::tryFrom($role);

        if ($user->is(auth()->user()) || $user->role === Role::SuperAdmin) {
            return;
        }

        if ($role !== '' && !in_array($newRole, Role::assignable(), true)) {
            return;
        }

        $user->role = $newRole;
        $user->save();

        unset($this->users);
        Flux::toast(__('The role of :name is changed.', ['name' => $user->name]), variant: 'success');
    }
};
?>

<div title="Users">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <flux:heading size="xl" level="1">{{ __('Manage Users') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Choose which screens each user can open') }}</flux:subheading>
        <flux:separator variant="subtle" />

        <div class="my-6 w-full space-y-6">
            <dl class="grid gap-x-4 gap-y-1 text-sm sm:grid-cols-[auto_1fr]">
                @foreach (App\Role::cases() as $role)
                    <dt class="font-medium text-zinc-800 dark:text-white">{{ $role->label() }}</dt>
                    <dd class="text-zinc-500 dark:text-zinc-400">{{ $role->description() }}</dd>
                @endforeach
            </dl>

            <div class="flex items-center gap-4">
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                    :placeholder="__('Search users...')" class="max-w-md" />
            </div>

            <div class="space-y-4">
                @foreach ($this->users as $user)
                    <div wire:key="user-{{ $user->id }}"
                        class="flex items-center justify-between gap-4 p-4 rounded-lg bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-800 shadow-sm">
                        <div class="flex flex-col">
                            <span class="font-medium dark:text-zinc-100 text-gray-900">{{ $user->name }}</span>
                            <span class="text-sm dark:text-zinc-400 text-gray-500">{{ $user->email }}</span>
                        </div>
                        <div>
                            @if ($user->id === auth()->id())
                                <flux:badge color="zinc">{{ __('You') }}</flux:badge>
                            @elseif ($user->role === App\Role::SuperAdmin)
                                <flux:badge color="zinc">{{ $user->role->label() }}</flux:badge>
                            @else
                                <flux:select wire:change="changeRole({{ $user->id }}, $event.target.value)" class="min-w-40"
                                    :aria-label="__('Role of :name', ['name' => $user->name])">
                                    <flux:select.option value="" :selected="$user->role === null">{{ __('No access') }}</flux:select.option>
                                    @foreach (App\Role::assignable() as $role)
                                        <flux:select.option value="{{ $role->value }}" :selected="$user->role === $role">{{ $role->label() }}</flux:select.option>
                                    @endforeach
                                </flux:select>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $this->users->links() }}
            </div>
        </div>
    </div>
</div>
