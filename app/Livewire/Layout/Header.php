<?php

namespace App\Livewire\Layout;

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Header extends Component
{
    public int $userId = 0;

    public function mount(): void
    {
        // 0 is a safe placeholder for guests: Livewire can't resolve a null
        // dynamic channel placeholder, and channel "App.Models.User.0" simply
        // never receives anything (guests can't authenticate on it anyway).
        $this->userId = Auth::id() ?? 0;
    }

    #[On('echo-private:App.Models.User.{userId},MessageSent')]
    public function refreshUnreadCount(): void
    {
        // Intentionally empty: render() below recomputes the unread count on
        // every request, this listener just triggers that fresh re-render
        // whenever the current user receives a message on any conversation.
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect(route('home'), navigate: true);
    }

    public function render()
    {
        return view('livewire.layout.header', [
            'unreadMessagesCount' => Auth::check() ? Auth::user()->unreadMessagesCount() : 0,
        ]);
    }
}
