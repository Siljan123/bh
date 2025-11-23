<x-appadmin-layout>
    <div class="min-h-screen bg-gray-50 py-2 sm:py-8">
        <div class="max-w-4xl mx-auto px-2 sm:px-4 mt-20">
            <div class="bg-white rounded-lg shadow-md">
                <!-- Header -->
                <div class="bg-blue-600 text-white px-3 sm:px-6 py-3 sm:py-4 rounded-t-lg">
                    <div class="flex justify-between items-start sm:items-center gap-2">
                        <!-- Left side: Back button and user info -->
                        <div class="flex items-start sm:items-center space-x-2 sm:space-x-4 min-w-0 flex-1">
                            <div class="min-w-0 flex-1">
                                <h1 class="text-base sm:text-2xl font-bold truncate">{{ $user->name }}</h1>
                                <p class="text-xs sm:text-sm text-blue-100 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Messages Container -->
                <div class="h-64 sm:h-80 md:h-96 overflow-y-auto p-3 sm:p-6 space-y-3 sm:space-y-4"
                    id="messagesContainer">
                    @foreach ($messages as $message)
                        <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }} message-item group"
                            data-message-id="{{ $message->id }}">
                            <div class="relative max-w-[85%] sm:max-w-xs lg:max-w-md">
                                <!-- Delete Message Button -->
                                <button
                                    class="absolute -left-6 sm:-left-8 top-1/2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 delete-message-btn"
                                    onclick="deleteMessage({{ $message->id }}, {{ $message->sender_id }})"
                                    title="{{ $message->sender_id === auth()->id() ? 'Delete your message' : 'Delete user message (Admin)' }}">
                                    <svg class="w-3 h-3 sm:w-4 sm:h-4 {{ $message->sender_id === auth()->id() ? 'text-red-500 hover:text-red-700' : 'text-purple-500 hover:text-purple-700' }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>

                                <div
                                    class="px-3 sm:px-4 py-2 rounded-lg {{ $message->sender_id === auth()->id() ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800' }}">
                                    <p class="text-xs sm:text-sm break-words">{{ $message->message }}</p>
                                    <p
                                        class="text-[10px] sm:text-xs mt-1 opacity-70 {{ $message->sender_id === auth()->id() ? 'text-blue-100' : 'text-gray-600' }}">
                                        {{ $message->created_at->format('M j, g:i A') }}
                                        @if ($message->sender_id !== auth()->id() && $message->read_at)
                                            <span class="ml-1 sm:ml-2">✓ Read</span>
                                        @endif
                                        @if ($message->sender_id !== auth()->id())
                                            <span class="block text-[10px] sm:text-xs italic mt-1">From:
                                                {{ $message->sender->name }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Message Form -->
                <div class="border-t border-gray-200 p-3 sm:p-6">
                    <form id="messageForm" class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                        @csrf
                        <input type="hidden" id="receiverId" value="{{ $user->id }}">
                        <input type="text" name="message" id="messageInput"
                            class="flex-1 border border-gray-300 rounded-lg px-3 sm:px-4 py-2 text-sm sm:text-base focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Type your message..." required>
                        <button type="submit" id="sendButton"
                            class="bg-blue-500 text-white px-4 sm:px-6 py-2 rounded-lg text-sm sm:text-base font-medium hover:bg-blue-600 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap">
                            Send
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let lastMessageId = {{ $messages->last() ? $messages->last()->id : 0 }};
        let pollInterval;
        let deletedMessageIds = new Set();

        // Initialize chat
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Initializing admin chat with lastMessageId:', lastMessageId);
            initializeMessageForm();
            startPolling();
            scrollToBottom();
        });

        // Send message via AJAX
        function initializeMessageForm() {
            document.getElementById('messageForm').addEventListener('submit', async function(e) {
                e.preventDefault();

                const messageInput = document.getElementById('messageInput');
                const receiverId = document.getElementById('receiverId').value;
                const message = messageInput.value.trim();

                if (!message) return;

                const sendButton = document.getElementById('sendButton');
                sendButton.disabled = true;
                const originalText = sendButton.textContent;
                sendButton.textContent = 'Sending...';

                try {
                    // Add message optimistically
                    const tempMessage = {
                        id: Date.now(),
                        sender_id: {{ auth()->id() }},
                        message: message,
                        created_at: new Date().toISOString(),
                        read_at: null
                    };

                    addMessageToChat(tempMessage, {{ auth()->id() }});
                    messageInput.value = '';
                    scrollToBottom();

                    // Send to server
                    const response = await fetch('{{ route('admin.messages.send') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            message: message,
                            receiver_id: receiverId
                        })
                    });

                    const data = await response.json();

                    if (data.success && data.message) {
                        // Update the temporary message with real data
                        updateMessageId(tempMessage.id, data.message.id);
                        lastMessageId = Math.max(lastMessageId, data.message.id);
                        console.log('Message sent successfully, new lastMessageId:', lastMessageId);
                    }

                } catch (error) {
                    console.error('Network error:', error);
                    showNotification('Failed to send message', 'error');
                } finally {
                    sendButton.disabled = false;
                    sendButton.textContent = originalText;
                }
            });
        }

        // Poll for new messages from user
        function startPolling() {
            console.log('Starting polling for new messages from user...');
            pollInterval = setInterval(async () => {
                await checkForNewMessages();
            }, 2000); // Check every 2 seconds
        }

        // Check for new messages from user
        async function checkForNewMessages() {
            try {
                console.log('Checking for new messages, lastMessageId:', lastMessageId);
                const response = await fetch(`/admin/messages/check-new/{{ $user->id }}/${lastMessageId}`);

                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }

                const data = await response.json();
                console.log('Polling response:', data);

                if (data.new_messages && data.new_messages.length > 0) {
                    console.log('New messages found:', data.new_messages.length);
                    data.new_messages.forEach(message => {
                        // Only add if not deleted
                        if (!deletedMessageIds.has(message.id)) {
                            addMessageToChat(message, {{ auth()->id() }});
                            lastMessageId = Math.max(lastMessageId, message.id);
                            console.log('Added new message, lastMessageId now:', lastMessageId);
                        }
                    });
                    scrollToBottom();

                    // Show notification for new messages
                    if (data.new_messages.length > 0 && document.hidden) {
                        showNotification(`New message from {{ $user->name }}`, 'info');
                    }
                }

            } catch (error) {
                console.error('Error polling messages:', error);
            }
        }

        // Add message to chat with delete functionality
        function addMessageToChat(message, currentUserId) {
            const container = document.getElementById('messagesContainer');
            const messageDiv = document.createElement('div');

            const isOwnMessage = message.sender_id === currentUserId;

            messageDiv.className = `flex ${isOwnMessage ? 'justify-end' : 'justify-start'} message-item group`;
            messageDiv.setAttribute('data-message-id', message.id);
            messageDiv.setAttribute('data-temp-id', message.tempId || '');

            messageDiv.innerHTML = `
                <div class="relative max-w-[85%] sm:max-w-xs lg:max-w-md">
                    <!-- Delete Button -->
                    <button class="absolute -left-6 sm:-left-8 top-1/2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 delete-message-btn"
                            onclick="deleteMessage(${message.id}, ${message.sender_id})"
                            title="${isOwnMessage ? 'Delete your message' : 'Delete user message (Admin)'}">
                        <svg class="w-3 h-3 sm:w-4 sm:h-4 ${isOwnMessage ? 'text-red-500 hover:text-red-700' : 'text-purple-500 hover:text-purple-700'}" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>

                    <div class="px-3 sm:px-4 py-2 rounded-lg ${isOwnMessage ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800'}">
                        <p class="text-xs sm:text-sm break-words">${escapeHtml(message.message)}</p>
                        <p class="text-[10px] sm:text-xs mt-1 opacity-70 ${isOwnMessage ? 'text-blue-100' : 'text-gray-600'}">
                            ${formatMessageTime(message.created_at)}
                            ${!isOwnMessage && message.read_at ? '<span class="ml-1 sm:ml-2">✓ Read</span>' : ''}
                            ${!isOwnMessage ? `<span class="block text-[10px] sm:text-xs italic mt-1">From: {{ $user->name }}</span>` : ''}
                        </p>
                    </div>
                </div>
            `;

            container.appendChild(messageDiv);

            // Add highlight animation for new messages from user
            if (!isOwnMessage) {
                messageDiv.style.animation = 'highlightMessage 2s ease-in-out';
                showNotification(`New message from {{ $user->name }}`, 'info');
            }
        }

        // Delete message function
        function deleteMessage(messageId, senderId, isAdmin = true, currentUserId = {{ auth()->id() }}) {
            let confirmMessage = 'Are you sure you want to delete this message?';

            if (isAdmin && senderId != currentUserId) {
                confirmMessage =
                    'You are about to delete a user\'s message as an admin. This will remove it for all users. Are you sure?';
            }

            if (!confirm(confirmMessage)) {
                return;
            }

            fetch(`/admin/messages/${messageId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        is_admin: isAdmin,
                        notify_all: true
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Pls refresh the page and try again');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        removeMessageFromDOM(messageId);
                        deletedMessageIds.add(messageId);

                        let successMessage = 'Message deleted successfully';
                        if (isAdmin && senderId != currentUserId) {
                            successMessage = 'Message deleted for all users (Admin action)';
                        }

                        showNotification(successMessage, 'success');
                    }
                })
                .catch(error => {
                    console.error('Error deleting message:', error);
                    showNotification('Pls refresh the page and try again', 'error');
                });
        }

        // Delete conversation function
        function deleteConversation(userId, userName) {
            if (!confirm(
                    `Are you sure you want to delete the entire conversation with ${userName}? This will delete ALL messages and cannot be undone.`
                )) {
                return;
            }

            fetch(`/admin/messages/conversation/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to delete conversation');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        showNotification('Conversation deleted successfully', 'success');
                        setTimeout(() => {
                            window.location.href = '{{ route('admin.messages.index') }}';
                        }, 1000);
                    }
                })
                .catch(error => {
                    console.error('Error deleting conversation:', error);
                    showNotification('Failed to delete conversation', 'error');
                });
        }

        // Remove message from DOM with animation
        function removeMessageFromDOM(messageId) {
            const messageElement = document.querySelector(`[data-message-id="${messageId}"]`);
            if (messageElement) {
                messageElement.style.transition = 'all 0.3s ease';
                messageElement.style.opacity = '0';
                messageElement.style.transform = 'translateX(20px)';
                messageElement.style.height = messageElement.offsetHeight + 'px';

                setTimeout(() => {
                    messageElement.style.height = '0';
                    messageElement.style.margin = '0';
                    messageElement.style.padding = '0';

                    setTimeout(() => {
                        messageElement.remove();
                    }, 300);
                }, 300);
            }
        }

        // Utility functions
        function scrollToBottom() {
            const container = document.getElementById('messagesContainer');
            container.scrollTop = container.scrollHeight;
        }

        function formatMessageTime(timestamp) {
            const date = new Date(timestamp);
            return date.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                hour: 'numeric',
                minute: 'numeric',
                hour12: true
            });
        }

        function escapeHtml(unsafe) {
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function updateMessageId(tempId, realId) {
            const messageDiv = document.querySelector(`[data-temp-id="${tempId}"]`);
            if (messageDiv) {
                messageDiv.setAttribute('data-message-id', realId);
                messageDiv.removeAttribute('data-temp-id');
            }
        }

        function showNotification(message, type = 'info') {
            // Desktop notification
            if ("Notification" in window && Notification.permission === "granted" && document.hidden) {
                new Notification("Admin Messages", {
                    body: message
                });
            }

            // In-app notification
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-3 sm:p-4 rounded-lg text-white z-50 text-xs sm:text-sm max-w-xs sm:max-w-sm ${
                type === 'success' ? 'bg-green-500' : 
                type === 'error' ? 'bg-red-500' : 'bg-blue-500'
            } transition-all duration-300 transform translate-x-full shadow-lg`;
            notification.textContent = message;
            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
                notification.classList.add('translate-x-0');
            }, 100);

            // Remove after 3 seconds
            setTimeout(() => {
                notification.classList.remove('translate-x-0');
                notification.classList.add('translate-x-full');
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Request notification permission
        if ("Notification" in window && Notification.permission === "default") {
            Notification.requestPermission();
        }

        // Clean up on page unload
        window.addEventListener('beforeunload', function() {
            if (pollInterval) {
                clearInterval(pollInterval);
            }
        });

        // Add CSS for animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes highlightMessage {
                0% { 
                    background-color: rgba(59, 130, 246, 0.1); 
                    transform: scale(1.02);
                }
                100% { 
                    background-color: transparent; 
                    transform: scale(1);
                }
            }
            .message-item {
                transition: all 0.3s ease;
            }
            
            /* Mobile-specific styles */
            @media (max-width: 640px) {
                .message-item .delete-message-btn {
                    opacity: 1; /* Always show on mobile for easier access */
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</x-appadmin-layout>
