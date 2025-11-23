@php
    if (auth()->user()->role === 'admin') {
        $conversations = \App\Models\User::where('role', 'user')
            ->where(function ($query) {
                $query
                    ->whereHas('sentMessages', function ($q) {
                        $q->where('receiver_id', auth()->id());
                    })
                    ->orWhereHas('receivedMessages', function ($q) {
                        $q->where('sender_id', auth()->id());
                    });
            })
            ->withCount([
                'sentMessages as unread_count' => function ($query) {
                    $query->where('receiver_id', auth()->id())->whereNull('read_at');
                },
            ])
            ->with([
                'sentMessages' => function ($query) {
                    $query->latest()->limit(1);
                },
            ])
            ->orderByRaw('unread_count DESC')
            ->orderByDesc(function ($query) {
                $query
                    ->select('created_at')
                    ->from('messages')
                    ->whereColumn('sender_id', 'users.id')
                    ->orWhereColumn('receiver_id', 'users.id')
                    ->orderBy('created_at', 'desc')
                    ->limit(1);
            })
            ->limit(10)
            ->get();
    } else {
        $admin = \App\Models\User::where('role', 'admin')->first();
        $conversations = collect([]);
        if ($admin) {
            $conversations = collect([$admin]);
        }
    }
@endphp

<div class="relative" x-data="{ open: false }">
    <!-- Messages Button -->
    <button @click="open = !open"
        class="relative p-2 text-gray-600 hover:text-gray-900 focus:outline-none focus:text-gray-900 transition duration-150 ease-in-out">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        @include('components.message-notification')
    </button>

    <!-- Dropdown Menu -->
    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50">

        <!-- Header -->
        <div class="px-4 py-3 border-b border-gray-200 bg-gray-50 rounded-t-lg">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Messages</h3>
                <span class="text-sm text-gray-500">
                    @if (auth()->user()->role === 'admin')
                        {{ $conversations->count() }} conversations
                    @else
                        Messages
                    @endif
                </span>
            </div>
        </div>

        <!-- Conversations List -->
        <div class="max-h-96 overflow-y-auto">
            @if ($conversations->count() > 0)
                @foreach ($conversations as $user)
                    @php
                        $lastMessage = $user->sentMessages->first() ?? $user->receivedMessages->first();
                        $unreadCount =
                            auth()->user()->role === 'admin'
                                ? $user->unread_count
                                : \App\Models\Message::where('receiver_id', auth()->id())
                                    ->where('sender_id', $user->id)
                                    ->whereNull('read_at')
                                    ->count();
                    @endphp

                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.messages.show', $user->id) : route('user.messages.index') }}"
                        class="flex items-center px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0 transition duration-150 ease-in-out">

                        <!-- User Avatar -->
                        <div class="flex-shrink-0 relative">
                            <div
                                class="w-12 h-12 bg-{{ auth()->user()->role === 'admin' ? 'blue' : 'emerald' }}-500 rounded-full flex items-center justify-center text-white font-bold text-lg">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            @if ($unreadCount > 0)
                                <span
                                    class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </div>

                        <!-- Conversation Info -->
                        <div class="ml-3 flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-900 truncate">
                                    {{ $user->name }}
                                </p>
                                @if ($lastMessage)
                                    <span class="text-xs text-gray-500 flex-shrink-0 ml-2">
                                        {{ $lastMessage->created_at->diffForHumans() }}
                                    </span>
                                @endif
                            </div>

                            @if ($lastMessage)
                                <p class="text-sm text-gray-600 truncate mt-1">
                                    @if (auth()->user()->role === 'admin')
                                        {{ $lastMessage->sender_id === auth()->id() ? 'You: ' : '' }}
                                    @else
                                        {{ $lastMessage->sender_id === auth()->id() ? 'You: ' : 'Admin: ' }}
                                    @endif
                                    {{ Str::limit($lastMessage->message, 35) }}
                                </p>
                            @else
                                <p class="text-sm text-gray-500 italic mt-1">No messages yet</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            @else
                <!-- Empty State -->
                <div class="px-4 py-8 text-center">
                    <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <p class="text-gray-500 text-sm">No conversations yet</p>
                    @if (auth()->user()->role === 'user')
                        <a href="{{ route('user.messages.index') }}"
                            class="inline-block mt-2 text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                            Start a conversation
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="px-4 py-3 border-t border-gray-200 bg-gray-50 rounded-b-lg">
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.messages.index') }}"
                    class="block text-center text-blue-600 hover:text-blue-700 font-medium text-sm">
                    View all conversations
                </a>
            @else
                <a href="{{ route('user.messages.index') }}"
                    class="block text-center text-emerald-600 hover:text-emerald-700 font-medium text-sm">
                    Go to messages
                </a>
            @endif
        </div>
    </div>
</div>
