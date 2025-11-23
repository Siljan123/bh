{{-- resources/views/admin/messages/index.blade.php --}}
<x-appadmin-layout>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-6xl mx-auto px-4">
            <div class="bg-white rounded-lg shadow-md">
                <!-- Header -->
                <div class="bg-blue-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold">Tenant Messages</h1>
                        <p class="text-blue-100">Manage conversations with tenants</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div id="connectionStatus" class="flex items-center space-x-1 text-blue-200">
                            <div class="w-2 h-2 bg-blue-300 rounded-full animate-pulse"></div>
                            <span class="text-sm">Real-time Active</span>
                        </div>
                        <button onclick="refreshConversations()"
                            class="bg-blue-700 hover:bg-blue-800 px-3 py-1 rounded text-sm transition-colors duration-200">
                            Refresh
                        </button>
                    </div>
                </div>

                <!-- Conversations List -->
                <div class="divide-y divide-gray-200" id="conversationsList">
                    <!-- Conversations will be loaded dynamically -->
                </div>

                <!-- Loading Indicator -->
                <div id="loadingIndicator" class="p-8 text-center">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                    <p class="text-gray-500 mt-2">Loading conversations...</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        let conversations = [];
        let conversationPollInterval;
        let lastUpdateTime = null;

        // Initialize conversations
        document.addEventListener('DOMContentLoaded', function() {
            loadConversations();
            startConversationPolling();
        });

        // Load conversations via AJAX
        async function loadConversations() {
            try {
                const response = await fetch('{{ route('admin.messages.conversation-counts') }}' + (lastUpdateTime ?
                    `?last_update=${lastUpdateTime}` : ''));
                const data = await response.json();

                conversations = data.conversations;
                lastUpdateTime = data.last_updated;

                renderConversations();
                updateTabTitle();

                // Show notification if there are new messages
                if (data.new_messages_count > 0 && !document.hidden) {
                    showNotification(`You have ${data.new_messages_count} new message(s)`, 'info');
                }

            } catch (error) {
                console.error('Error loading conversations:', error);
                showNotification('Failed to load conversations', 'error');
            } finally {
                document.getElementById('loadingIndicator').classList.add('hidden');
            }
        }

        // Render conversations list
        function renderConversations() {
            const container = document.getElementById('conversationsList');

            if (conversations.length === 0) {
                container.innerHTML = `
                    <div class="p-8 text-center text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        <p>No conversations yet.</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = conversations.map(conversation => `
                <div class="conversation-item" data-user-id="${conversation.id}">
                    <a href="{{ route('admin.messages.show', '') }}/${conversation.id}" 
                       class="block p-6 hover:bg-gray-50 transition-colors duration-200 relative">
                        <!-- New message indicator -->
                        ${conversation.has_new_messages ? `
                                                    <div class="absolute top-2 right-2 w-3 h-3 bg-red-500 rounded-full animate-pulse"></div>
                                                ` : ''}
                        
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                                    ${conversation.name.charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">${escapeHtml(conversation.name)}</h3>
                                    <p class="text-sm text-gray-600">
                                        ${conversation.last_message ? escapeHtml(conversation.last_message.message.substring(0, 50)) + (conversation.last_message.message.length > 50 ? '...' : '') : 'No messages yet'}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                ${conversation.unread_count > 0 ? `
                                                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full unread-badge">
                                                                ${conversation.unread_count} unread
                                                            </span>
                                                        ` : ''}
                                <p class="text-sm text-gray-500 mt-1">
                                    ${conversation.last_message ? formatTimeAgo(conversation.last_message.created_at) : ''}
                                </p>
                            </div>
                        </div>
                    </a>
                    
                    <!-- Delete Conversation Button -->
                    <div class="px-6 pb-4 flex justify-end">
                        <button onclick="deleteConversation(${conversation.id}, '${escapeHtml(conversation.name)}')"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition-colors duration-200 flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Delete Conversation</span>
                        </button>
                    </div>
                </div>
            `).join('');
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
                        // Remove conversation from DOM
                        const conversationElement = document.querySelector(`[data-user-id="${userId}"]`);
                        if (conversationElement) {
                            conversationElement.style.transition = 'all 0.3s ease';
                            conversationElement.style.opacity = '0';
                            conversationElement.style.height = conversationElement.offsetHeight + 'px';

                            setTimeout(() => {
                                conversationElement.style.height = '0';
                                conversationElement.style.margin = '0';
                                conversationElement.style.padding = '0';

                                setTimeout(() => {
                                    conversationElement.remove();
                                    // Reload conversations to update the list
                                    loadConversations();
                                }, 300);
                            }, 300);
                        }

                        showNotification('Conversation deleted successfully', 'success');
                    }
                })
                .catch(error => {
                    console.error('Error deleting conversation:', error);
                    showNotification('Failed to delete conversation', 'error');
                });
        }

        // Poll for conversation updates
        function startConversationPolling() {
            // Poll every 3 seconds for real-time updates
            conversationPollInterval = setInterval(async () => {
                await loadConversations();
            }, 3000);
        }

        // Update browser tab title with total unread count
        function updateTabTitle() {
            const totalUnread = conversations.reduce((sum, conv) => sum + conv.unread_count, 0);
            const baseTitle = 'Admin Messages';
            if (totalUnread > 0) {
                document.title = `(${totalUnread}) ${baseTitle}`;
            } else {
                document.title = baseTitle;
            }
        }

        // Utility functions
        function refreshConversations() {
            document.getElementById('loadingIndicator').classList.remove('hidden');
            loadConversations();
        }

        function formatTimeAgo(timestamp) {
            const date = new Date(timestamp);
            const now = new Date();
            const diffInSeconds = Math.floor((now - date) / 1000);

            if (diffInSeconds < 60) return 'Just now';
            if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}m ago`;
            if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}h ago`;
            if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)}d ago`;

            return date.toLocaleDateString();
        }

        function escapeHtml(unsafe) {
            if (!unsafe) return '';
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 p-4 rounded-lg text-white z-50 ${
                type === 'success' ? 'bg-green-500' : 
                type === 'error' ? 'bg-red-500' : 'bg-blue-500'
            } transition-all duration-300 transform translate-x-full`;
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

        // Clean up on page unload
        window.addEventListener('beforeunload', function() {
            if (conversationPollInterval) {
                clearInterval(conversationPollInterval);
            }
        });
    </script>
</x-appadmin-layout>
