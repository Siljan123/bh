<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-2 sm:py-8">
        <div class="max-w-4xl mx-auto px-2 sm:px-4">
            <div class="bg-white rounded-lg shadow-md">
                <!-- Header -->
                <div class="bg-emerald-600 text-white px-3 sm:px-6 py-3 sm:py-4 rounded-t-lg">
                    <div class="flex justify-between items-start sm:items-center gap-2">
                        <!-- Left side: Title and subtitle -->
                        <div class="min-w-0 flex-1">
                            <h1 class="text-base sm:text-2xl font-bold">Messages with Admin</h1>
                            <p class="text-xs sm:text-sm text-emerald-100 hidden sm:block">Chat with property
                                administration</p>
                        </div>

                        <!-- Right side: Status and refresh button -->
                        <div class="flex items-center space-x-2 flex-shrink-0">
                            <!-- Connection status - hidden on very small screens -->
                            <div id="connectionStatus" class="hidden md:flex items-center space-x-1 text-emerald-200">
                                <div class="w-2 h-2 bg-emerald-300 rounded-full animate-pulse"></div>
                                <span class="text-sm">Connected</span>
                            </div>

                            <!-- Refresh button -->
                            <button onclick="refreshMessages()"
                                class="bg-emerald-700 hover:bg-emerald-800 p-2 sm:px-3 sm:py-1 rounded text-xs sm:text-sm transition-colors duration-200 flex items-center space-x-1"
                                title="Refresh messages">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                    </path>
                                </svg>
                                <span class="hidden sm:inline">Refresh</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Messages Container -->
                <div class="h-64 sm:h-80 md:h-96 overflow-y-auto p-3 sm:p-6 space-y-3 sm:space-y-4"
                    id="messagesContainer">
                    @foreach ($messages as $message)
                        @include('partials.message', [
                            'message' => $message,
                            'current_user_id' => Auth::id(),
                        ])
                    @endforeach
                </div>

                <!-- Message Form -->
                <div class="border-t border-gray-200 p-3 sm:p-6">
                    <form id="messageForm" class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                        @csrf
                        <input type="hidden" id="receiverId" value="{{ $admin->id }}">
                        <input type="text" name="message" id="messageInput"
                            class="flex-1 border border-gray-300 rounded-lg px-3 sm:px-4 py-2 text-sm sm:text-base focus:ring-2 focus:ring-emerald-500 focus:border-transparent"
                            placeholder="Type your message..." required>
                        <button type="submit" id="sendButton"
                            class="bg-emerald-500 text-white px-4 sm:px-6 py-2 rounded-lg text-sm sm:text-base font-medium hover:bg-emerald-600 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed whitespace-nowrap">
                            Send
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let lastMessageId = 0;
        let pollInterval;
        let deletedMessageIds = new Set(); // Track deleted messages

        // Initialize lastMessageId from existing messages
        @if ($messages->count() > 0)
            lastMessageId = Math.max(...@json($messages->pluck('id')));
        @endif

        // Initialize chat
        document.addEventListener('DOMContentLoaded', function() {
            initializeDeleteButtons();
            startPolling();
            scrollToBottom();
        });

        // Send message via AJAX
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
                    sender_id: {{ Auth::id() }},
                    message: message,
                    created_at: new Date().toISOString(),
                    read_at: null
                };

                addMessageToChat(tempMessage, {{ Auth::id() }});
                messageInput.value = '';
                scrollToBottom();

                // Send to server in background
                const response = await fetch('{{ route('user.messages.send') }}', {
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
                }

            } catch (error) {
                console.error('Network error:', error);
                showErrorNotification('Failed to send message');
            } finally {
                sendButton.disabled = false;
                sendButton.textContent = originalText;
            }
        });

        // Poll for new messages and check for deletions
        function startPolling() {
            pollInterval = setInterval(async () => {
                try {
                    const response = await fetch(`/user/messages/check/${lastMessageId}`);
                    const data = await response.json();

                    if (data.new_messages && data.new_messages.length > 0) {
                        console.log('New messages received:', data.new_messages);
                        data.new_messages.forEach(message => {
                            // Only add if not deleted
                            if (!deletedMessageIds.has(message.id)) {
                                addMessageToChat(message, {{ Auth::id() }});
                                lastMessageId = Math.max(lastMessageId, message.id);
                            }
                        });
                        scrollToBottom();

                        // Show notification
                        if (document.hidden) {
                            showNotification('New message from Admin');
                        }
                    }

                    // Check for deleted messages
                    if (data.deleted_messages && data.deleted_messages.length > 0) {
                        data.deleted_messages.forEach(messageId => {
                            removeMessageFromDOM(messageId);
                            deletedMessageIds.add(messageId);
                        });
                    }

                } catch (error) {
                    console.error('Error polling messages:', error);
                }
            }, 2000);
        }

        // Add message to chat with delete functionality
        function addMessageToChat(message, currentUserId) {
            const container = document.getElementById('messagesContainer');
            const messageDiv = document.createElement('div');

            const isOwnMessage = message.sender_id === currentUserId;
            const canDelete = isOwnMessage || {{ auth()->user()->role === 'admin' ? 'true' : 'false' }};

            messageDiv.className = `flex ${isOwnMessage ? 'justify-end' : 'justify-start'} message-item group`;
            messageDiv.setAttribute('data-message-id', message.id);
            messageDiv.setAttribute('data-temp-id', message.tempId || '');

            messageDiv.innerHTML = `
                <div class="relative max-w-[85%] sm:max-w-xs lg:max-w-md">
                    ${canDelete ? `
                            <button class="absolute -left-6 sm:-left-8 top-1/2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-opacity duration-200 delete-message-btn"
                                    data-message-id="${message.id}"
                                    data-sender-id="${message.sender_id}"
                                    title="${!isOwnMessage && {{ auth()->user()->role === 'admin' ? 'true' : 'false' }} ? 'Delete message (Admin)' : 'Delete message'}">
                                <svg class="w-3 h-3 sm:w-4 sm:h-4 ${!isOwnMessage && {{ auth()->user()->role === 'admin' ? 'true' : 'false' }} ? 'text-purple-500 hover:text-purple-700' : 'text-red-500 hover:text-red-700'}" 
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        ` : ''}
                    
                    <div class="px-3 sm:px-4 py-2 rounded-lg ${isOwnMessage ? 'bg-emerald-500 text-white' : 'bg-gray-200 text-gray-800'}">
                        <p class="text-xs sm:text-sm break-words">${escapeHtml(message.message)}</p>
                        <p class="text-[10px] sm:text-xs mt-1 opacity-70 ${isOwnMessage ? 'text-emerald-100' : 'text-gray-600'}">
                            ${formatMessageTime(message.created_at)}
                            ${!isOwnMessage && message.read_at ? '<span class="ml-1 sm:ml-2">✓ Read</span>' : ''}
                        </p>
                    </div>
                </div>
            `;

            container.appendChild(messageDiv);

            // Add event listener to the new delete button
            const deleteBtn = messageDiv.querySelector('.delete-message-btn');
            if (deleteBtn) {
                deleteBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const messageId = this.getAttribute('data-message-id');
                    const senderId = this.getAttribute('data-sender-id');
                    const isAdmin = {{ auth()->user()->role === 'admin' ? 'true' : 'false' }};
                    const currentUserId = {{ auth()->id() }};

                    deleteMessage(messageId, senderId, isAdmin, currentUserId);
                });
            }

            // Add highlight animation for new messages from admin
            if (!isOwnMessage) {
                messageDiv.style.animation = 'highlightMessage 2s ease-in-out';
            }
        }

        // Initialize delete buttons for existing messages
        function initializeDeleteButtons() {
            document.querySelectorAll('.delete-message-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const messageId = this.getAttribute('data-message-id');
                    const senderId = this.getAttribute('data-sender-id');
                    const isAdmin = {{ auth()->user()->role === 'admin' ? 'true' : 'false' }};
                    const currentUserId = {{ auth()->id() }};

                    deleteMessage(messageId, senderId, isAdmin, currentUserId);
                });
            });
        }

        // Delete message function
        function deleteMessage(messageId, senderId, isAdmin, currentUserId) {
            let confirmMessage = 'Are you sure you want to delete this message?';

            if (isAdmin && senderId != currentUserId) {
                confirmMessage =
                    'You are about to delete a user\'s message as an admin. This will remove it for all users. Are you sure?';
            }

            if (!confirm(confirmMessage)) {
                return;
            }

            fetch(`/messages/${messageId}`, {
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
                        throw new Error('refresh the page and try again.');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Remove message from DOM with animation
                        removeMessageFromDOM(messageId);
                        deletedMessageIds.add(messageId);

                        let successMessage = 'Message deleted successfully';
                        if (isAdmin && senderId != currentUserId) {
                            successMessage = 'Message deleted for all users (Admin action)';
                        }

                        showSuccessNotification(successMessage);
                    }
                })
                .catch(error => {
                    console.error('Error deleting message:', error);
                    showErrorNotification('Pls refresh the page and try again.');
                });
        }

        // Remove message from DOM with animation
        function removeMessageFromDOM(messageId) {
            const messageElement = document.querySelector(`[data-message-id="${messageId}"]`);
            if (messageElement) {
                // Add fade-out animation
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

        // Update temporary message ID with real ID from server
        function updateMessageId(tempId, realId) {
            const messageDiv = document.querySelector(`[data-temp-id="${tempId}"]`);
            if (messageDiv) {
                messageDiv.setAttribute('data-message-id', realId);
                messageDiv.removeAttribute('data-temp-id');
            }
        }

        // Utility functions
        function scrollToBottom() {
            const container = document.getElementById('messagesContainer');
            container.scrollTop = container.scrollHeight;
        }

        function refreshMessages() {
            location.reload();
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

        function showNotification(message) {
            if ("Notification" in window && Notification.permission === "granted") {
                new Notification("New Message", {
                    body: message
                });
            }
        }

        function showSuccessNotification(message) {
            showCustomNotification(message, 'bg-green-500');
        }

        function showErrorNotification(message) {
            showCustomNotification(message, 'bg-red-500');
        }

        function showCustomNotification(message, bgColor) {
            const notification = document.createElement('div');
            notification.className =
                `fixed top-4 right-4 p-3 sm:p-4 rounded-lg text-white z-50 text-xs sm:text-sm max-w-xs sm:max-w-sm ${bgColor} transition-all duration-300 transform translate-x-full shadow-lg`;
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
                    background-color: rgba(16, 185, 129, 0.1); 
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
</x-app-layout>
