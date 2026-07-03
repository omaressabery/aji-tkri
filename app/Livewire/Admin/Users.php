<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class Users extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function toggleActive(User $user): void
    {
        if ($user->id === Auth::id()) {
            return;
        }

        $user->update(['is_active' => ! $user->is_active]);
    }

    public function changeRole(User $user, string $role): void
    {
        if ($user->id === Auth::id()) {
            return;
        }

        $user->syncRoles([$role]);
    }

    public function delete(User $user): void
    {
        if ($user->id === Auth::id()) {
            return;
        }

        $user->delete();
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%"))
            ->with('roles')
            ->latest()
            ->paginate(15);

        return view('livewire.admin.users', [
            'users' => $users,
        ]);
    }
}
