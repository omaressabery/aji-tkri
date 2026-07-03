<div
    x-data="{ showNewMessage: @entangle('showNewMessage') }"
    x-init="
        window.__chatSubscribe($wire.activeConversationId);
        Livewire.on('conversation-opened', (e) => window.__chatSubscribe(e.id));

        const scrollToBottom = () => {
            const el = document.getElementById('chat-messages');
            if (el) el.scrollTop = el.scrollHeight;
        };

        // Livewire morphs the DOM asynchronously, and the delay grows with the
        // number of messages being patched. A MutationObserver reacts to the
        // actual DOM change instead of guessing a fixed tick/frame delay, so it
        // keeps working reliably on long conversations. It's attached to the
        // whole widget (not #chat-messages directly) because that element does
        // not exist yet on first paint when no conversation is selected.
        new MutationObserver(scrollToBottom).observe($el, { childList: true, subtree: true });

        Livewire.on('scroll-messages', () => requestAnimationFrame(scrollToBottom));
        requestAnimationFrame(scrollToBottom);
    "
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
>
    <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('messages.chat.title') }}</h1>

    <div class="bg-white rounded-2xl ring-1 ring-gray-100 shadow-sm grid grid-cols-1 md:grid-cols-3 h-[70vh] overflow-hidden">
        <!-- Conversation list -->
        <div class="md:col-span-1 min-h-0 border-e border-gray-100 flex flex-col {{ $this->activeConversationId ? 'hidden md:flex' : 'flex' }}">
            <div class="p-4 border-b border-gray-100">
                <button @click="showNewMessage = true" class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    {{ __('messages.chat.new_message') }}
                </button>
            </div>

            <div class="flex-1 min-h-0 overflow-y-auto divide-y divide-gray-100">
                @forelse ($this->conversations as $conversation)
                    @php $other = $conversation->otherParticipant(auth()->user()); @endphp
                    <button wire:click="selectConversation({{ $conversation->id }})" wire:key="conv-{{ $conversation->id }}"
                            class="w-full text-start p-4 flex items-center gap-3 hover:bg-gray-50 transition {{ $this->activeConversationId === $conversation->id ? 'bg-primary-50/60' : '' }}">
                        <span class="w-10 h-10 shrink-0 rounded-full bg-primary-600 text-white flex items-center justify-center font-semibold">
                            {{ $other ? mb_strtoupper(mb_substr($other->name, 0, 1)) : '?' }}
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="flex items-center justify-between">
                                <span class="font-semibold text-sm text-gray-800 truncate">{{ $other?->name ?? '—' }}</span>
                                @if ($conversation->last_message_at)
                                    <span class="text-[11px] text-gray-400 shrink-0">{{ $conversation->last_message_at->diffForHumans() }}</span>
                                @endif
                            </span>
                            <span class="block text-xs text-gray-500 truncate">{{ $conversation->messages->first()?->body ?? '' }}</span>
                        </span>
                    </button>
                @empty
                    <p class="p-6 text-center text-sm text-gray-400">{{ __('messages.chat.no_conversations') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Thread -->
        <div class="md:col-span-2 min-h-0 flex flex-col {{ $this->activeConversationId ? 'flex' : 'hidden md:flex' }}">
            @if ($this->activeConversation)
                @php $other = $this->activeConversation->otherParticipant(auth()->user()); @endphp

                <div class="p-4 border-b border-gray-100 flex items-center gap-3">
                    <button wire:click="$set('activeConversationId', null)" class="md:hidden text-gray-400 hover:text-gray-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                    </button>
                    <span class="w-9 h-9 rounded-full bg-primary-600 text-white flex items-center justify-center font-semibold text-sm">
                        {{ $other ? mb_strtoupper(mb_substr($other->name, 0, 1)) : '?' }}
                    </span>
                    <span class="font-semibold text-gray-900">{{ $other?->name ?? '—' }}</span>
                </div>

                <div id="chat-messages" class="flex-1 min-h-0 overflow-y-auto p-4 space-y-3">
                    @forelse ($this->chatMessages as $message)
                        @php $isMine = $message->sender_id === auth()->id(); @endphp
                        <div wire:key="msg-{{ $message->id }}" class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[75%] rounded-2xl px-4 py-2 text-sm {{ $isMine ? 'bg-primary-600 text-white rounded-br-sm' : 'bg-gray-100 text-gray-800 rounded-bl-sm' }}">
                                <p class="whitespace-pre-line">{{ $message->body }}</p>
                                <p class="mt-1 text-[10px] {{ $isMine ? 'text-white/70' : 'text-gray-400' }}">{{ $message->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-sm text-gray-400 py-10">{{ __('messages.chat.no_messages_yet') }}</p>
                    @endforelse
                </div>

                <form wire:submit="send" class="p-4 border-t border-gray-100 flex items-end gap-3">
                    <textarea wire:model="body" rows="1" placeholder="{{ __('messages.chat.type_message') }}"
                              class="flex-1 rounded-xl border-gray-200 text-sm resize-none focus:ring-primary-500 focus:border-primary-500"
                              onkeydown="if(event.key==='Enter' && !event.shiftKey){event.preventDefault(); this.closest('form').requestSubmit();}"></textarea>
                    <button type="submit" class="w-10 h-10 shrink-0 flex items-center justify-center rounded-full bg-primary-600 hover:bg-primary-700 text-white transition">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-6 6m6-6l6 6"/></svg>
                    </button>
                </form>
                @error('body') <p class="px-4 pb-3 text-xs text-red-600">{{ $message }}</p> @enderror
            @else
                <div class="flex-1 flex items-center justify-center text-sm text-gray-400 p-6 text-center">
                    {{ __('messages.chat.no_conversation_selected') }}
                </div>
            @endif
        </div>
    </div>

    <!-- New message modal -->
    <div x-show="showNewMessage" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="absolute inset-0 bg-black/40" @click="showNewMessage = false"></div>
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-gray-900">{{ __('messages.chat.new_message') }}</h2>
                <button @click="showNewMessage = false" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>

            <input type="text" wire:model.live.debounce.300ms="userSearch" placeholder="{{ __('messages.chat.search_user') }}"
                   class="w-full rounded-xl border-gray-200 text-sm focus:ring-primary-500 focus:border-primary-500">

            <div class="mt-3 max-h-64 overflow-y-auto divide-y divide-gray-100">
                @forelse ($this->searchResults as $user)
                    <button wire:click="startConversation({{ $user->id }})" wire:key="search-{{ $user->id }}"
                            class="w-full text-start p-3 flex items-center gap-3 hover:bg-gray-50 rounded-lg">
                        <span class="w-8 h-8 rounded-full bg-primary-600 text-white flex items-center justify-center text-xs font-semibold">
                            {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                        </span>
                        <span>
                            <span class="block text-sm font-medium text-gray-800">{{ $user->name }}</span>
                            <span class="block text-xs text-gray-400">{{ $user->email }}</span>
                        </span>
                    </button>
                @empty
                    @if (trim($userSearch) !== '')
                        <p class="p-4 text-center text-sm text-gray-400">{{ __('messages.chat.no_results') }}</p>
                    @endif
                @endforelse
            </div>
        </div>
    </div>
</div>

@script
<script>
    if (! window.__chatSubscribe) {
        window.__chatCurrentChannel = null;

        window.__chatSubscribe = (conversationId) => {
            if (window.__chatCurrentChannel) {
                window.Echo.leave(`conversation.${window.__chatCurrentChannel}`);
            }

            window.__chatCurrentChannel = conversationId;

            if (conversationId) {
                window.Echo.private(`conversation.${conversationId}`)
                    .listen('.MessageSent', (event) => {
                        Livewire.dispatch('message-received', { conversationId: event.message.conversation_id });
                    });
            }
        };
    }
</script>
@endscript
