<?php

namespace App\Livewire\Chat;

use App\Events\MessageSent;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.site')]
class Index extends Component
{
    public ?int $activeConversationId = null;

    public string $body = '';

    public string $userSearch = '';

    public bool $showNewMessage = false;

    public function mount(): void
    {
        $withUserId = (int) request()->query('with');

        if ($withUserId && $withUserId !== Auth::id()) {
            $other = User::find($withUserId);

            if ($other) {
                $conversation = Conversation::betweenUsers(Auth::user(), $other);
                $this->activeConversationId = $conversation->id;
            }
        }

        if (! $this->activeConversationId) {
            $this->activeConversationId = $this->conversations->first()?->id;
        }

        if ($this->activeConversationId) {
            $this->markAsRead($this->activeConversationId);
        }
    }

    #[Computed]
    public function conversations()
    {
        return Auth::user()->conversations()
            ->with(['participants', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->orderByDesc('last_message_at')
            ->get();
    }

    #[Computed]
    public function activeConversation(): ?Conversation
    {
        if (! $this->activeConversationId) {
            return null;
        }

        return $this->conversations->firstWhere('id', $this->activeConversationId);
    }

    #[Computed]
    public function chatMessages()
    {
        if (! $this->activeConversationId) {
            return collect();
        }

        return ChatMessage::where('conversation_id', $this->activeConversationId)
            ->with('sender')
            ->orderBy('created_at')
            ->get();
    }

    #[Computed]
    public function searchResults()
    {
        if (trim($this->userSearch) === '') {
            return collect();
        }

        return User::where('id', '!=', Auth::id())
            ->where(function ($q) {
                $q->where('name', 'like', "%{$this->userSearch}%")
                    ->orWhere('email', 'like', "%{$this->userSearch}%");
            })
            ->limit(10)
            ->get();
    }

    public function selectConversation(int $conversationId): void
    {
        $this->activeConversationId = $conversationId;
        $this->markAsRead($conversationId);
        $this->dispatch('conversation-opened', id: $conversationId);
        $this->dispatch('scroll-messages');
    }

    public function startConversation(int $userId): void
    {
        $other = User::findOrFail($userId);

        $conversation = Conversation::betweenUsers(Auth::user(), $other);

        $this->showNewMessage = false;
        $this->userSearch = '';
        unset($this->conversations);

        $this->selectConversation($conversation->id);
    }

    public function send(): void
    {
        $this->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        if (! $this->activeConversationId) {
            return;
        }

        $message = ChatMessage::create([
            'conversation_id' => $this->activeConversationId,
            'sender_id' => Auth::id(),
            'body' => $this->body,
        ]);

        Conversation::whereKey($this->activeConversationId)->update(['last_message_at' => now()]);

        $this->markAsRead($this->activeConversationId);

        broadcast(new MessageSent($message))->toOthers();

        $this->body = '';

        unset($this->conversations, $this->chatMessages);

        $this->dispatch('scroll-messages');
    }

    #[On('message-received')]
    public function receiveMessage(int $conversationId): void
    {
        if ($conversationId === $this->activeConversationId) {
            $this->markAsRead($conversationId);
        }

        unset($this->conversations, $this->chatMessages);

        $this->dispatch('scroll-messages');
    }

    protected function markAsRead(int $conversationId): void
    {
        Auth::user()->conversations()->updateExistingPivot($conversationId, [
            'last_read_at' => now(),
        ]);
    }

    public function render()
    {
        return view('livewire.chat.index');
    }
}
