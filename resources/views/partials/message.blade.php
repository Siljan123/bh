<div class="flex {{ $message->sender_id === $current_user_id ? 'justify-end' : 'justify-start' }} message-item group"
    data-message-id="{{ $message->id }}">
    <div
        class="relative max-w-xs lg:max-w-md px-4 py-2 rounded-lg {{ $message->sender_id === $current_user_id ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-800' }}">

        <!-- Delete Button -->
        @if (auth()->user()->role === 'admin' || $message->sender_id === $current_user_id)
            <button
                class="absolute -left-8 top-1/2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 delete-message-btn"
                data-message-id="{{ $message->id }}" data-sender-id="{{ $message->sender_id }}"
                title="{{ auth()->user()->role === 'admin' && $message->sender_id !== $current_user_id ? 'Delete message (Admin)' : 'Delete message' }}">
                <svg class="w-4 h-4 {{ auth()->user()->role === 'admin' && $message->sender_id !== $current_user_id ? 'text-purple-500 hover:text-purple-700' : 'text-red-500 hover:text-red-700' }}"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
            </button>
        @endif

        <p class="text-sm">{{ $message->message }}</p>
        <p
            class="text-xs mt-1 opacity-70 {{ $message->sender_id === $current_user_id ? 'text-emerald-100' : 'text-gray-600' }}">
            {{ $message->created_at->format('M j, g:i A') }}
            @if ($message->sender_id !== $current_user_id && $message->isRead())
                <span class="ml-2">✓ Read</span>
            @endif
        </p>
    </div>
</div>
