<nav x-data="{ open: false }" class="nav-modern fixed w-full z-10 ">
    <style>
        .nav-modern {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .nav-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 4.5rem;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-icon {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 0.625rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            letter-spacing: -0.025em;
        }

        .nav-links-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 0.5rem;
            border-radius: 12px;
        }

        .nav-link-modern {
            padding: 0.625rem 1.25rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            font-size: 0.9375rem;
            border-radius: 8px;
            transition: all 0.2s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .nav-link-modern:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .nav-link-modern.active {
            background: white;
            color: #2563eb;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .user-dropdown {
            position: relative;
        }

        .dropdown-trigger {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            color: white;
            font-weight: 500;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .dropdown-trigger:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: white;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .mobile-menu-button {
            display: none;
            padding: 0.5rem;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            cursor: pointer;
        }

        .mobile-menu {
            display: none;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            margin-top: 1rem;
            padding: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu.active {
            display: block;
        }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            color: #334155;
            font-weight: 500;
            font-size: 0.9375rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
            margin-bottom: 0.375rem;
        }

        .mobile-nav-link:hover {
            background: #f1f5f9;
        }

        .mobile-nav-link.active {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            font-weight: 600;
        }

        .mobile-user-section {
            border-top: 1px solid #e2e8f0;
            margin-top: 1rem;
            padding-top: 1rem;
        }

        .mobile-user-info {
            padding: 0.75rem 1rem;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 0.75rem;
        }

        .mobile-user-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.9375rem;
        }

        .mobile-user-email {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.125rem;
        }

        /* Messages Dropdown Styles */
        .messages-dropdown {
            position: relative;
        }

        .messages-trigger {
            position: relative;
            padding: 0.5rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .messages-trigger:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.1);
            }
        }

        .messages-dropdown-menu {
            position: absolute;
            right: 0;
            top: 100%;
            margin-top: 0.5rem;
            width: 360px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid #e2e8f0;
            z-index: 50;
            overflow: hidden;
        }

        .messages-header {
            padding: 1rem 1.25rem;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .messages-header h3 {
            font-weight: 600;
            font-size: 1.125rem;
            margin: 0;
        }

        .messages-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .message-item {
            display: flex;
            align-items: center;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            transition: background-color 0.2s;
            text-decoration: none;
            color: inherit;
        }

        .message-item:hover {
            background: #f8fafc;
        }

        .message-item:last-child {
            border-bottom: none;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.875rem;
            flex-shrink: 0;
        }

        .message-content {
            flex: 1;
            margin-left: 0.75rem;
            min-width: 0;
        }

        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.25rem;
        }

        .message-sender {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.875rem;
        }

        .message-time {
            font-size: 0.75rem;
            color: #64748b;
        }

        .message-preview {
            font-size: 0.8125rem;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .message-unread {
            background: #f0f9ff;
        }

        .message-unread .message-sender {
            color: #2563eb;
        }

        .messages-footer {
            padding: 0.875rem 1.25rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .view-all-link {
            display: block;
            text-align: center;
            color: #3b82f6;
            font-weight: 500;
            font-size: 0.875rem;
            text-decoration: none;
            transition: color 0.2s;
        }

        .view-all-link:hover {
            color: #2563eb;
        }

        .no-messages {
            padding: 2rem 1.25rem;
            text-align: center;
            color: #64748b;
        }

        .no-messages svg {
            margin-bottom: 0.5rem;
        }

        @media (max-width: 640px) {
            .nav-links-container {
                display: none;
            }

            .mobile-menu-button {
                display: flex;
            }

            .brand-text {
                font-size: 1.125rem;
            }

            .messages-dropdown-menu {
                width: 300px;
                right: -50px;
            }
        }
    </style>

    <!-- Primary Navigation Menu -->
    <div class="nav-container">
        <div class="nav-wrapper">
            <!-- Brand Logo -->
            <div class="nav-brand">
                <div class="brand-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" style="color: white;">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>

            </div>

            <!-- Desktop Navigation Links -->
            @auth
                @if (Auth::user()->role === 'admin')
                    <div class="nav-links-container">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link-modern {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            {{ __('Rooms') }}
                        </a>
                        <a href="{{ route('admin.customer') }}"
                            class="nav-link-modern {{ request()->routeIs('admin.customer') ? 'active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            {{ __('Tenants') }}
                        </a>
                        <a href="{{ route('admin.payments.index') }}"
                            class="nav-link-modern {{ request()->routeIs('admin.payments.index') ? 'active' : '' }}">
                            {{ __('₱ Payments Records') }}
                        </a>
                        <a href="{{ route('admin.report') }}"
                            class="nav-link-modern {{ request()->routeIs('admin.report') ? 'active' : '' }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                            {{ __('Reports') }}
                        </a>
                    </div>
                @endif
            @endauth

            <!-- Right Side Navigation -->
            @auth
                <div class="user-dropdown" style="display: flex; align-items: center; gap: 0.75rem;">
                    &nbsp;
                    <!-- User Dropdown -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="dropdown-trigger">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span>{{ Auth::user()->name }}</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @if (Auth::user()->role === 'admin')
                                <x-dropdown-link :href="route('admin.profile.edit')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                            @endif

                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>

                    <!-- Messages Dropdown -->
                    <div class="messages-dropdown" x-data="{ messagesOpen: false }">
                        <button @click="messagesOpen = !messagesOpen" class="messages-trigger">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                            @php
                                $unreadCount =
                                    auth()->user()->role === 'admin'
                                        ? \App\Models\Message::where('receiver_id', auth()->id())
                                            ->where('sender_type', 'user')
                                            ->whereNull('read_at')
                                            ->count()
                                        : \App\Models\Message::where('receiver_id', auth()->id())
                                            ->where(
                                                'sender_id',
                                                \App\Models\User::where('role', 'admin')->first()->id ?? 0,
                                            )
                                            ->whereNull('read_at')
                                            ->count();
                            @endphp
                            @if ($unreadCount > 0)
                                <span class="notification-badge">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <!-- Messages Dropdown Menu -->
                        <div x-show="messagesOpen" @click.away="messagesOpen = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="transform opacity-0 scale-95"
                            x-transition:enter-end="transform opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-75"
                            x-transition:leave-start="transform opacity-100 scale-100"
                            x-transition:leave-end="transform opacity-0 scale-95" class="messages-dropdown-menu"
                            style="display: none;">

                            <!-- Messages Header -->
                            <div class="messages-header">
                                <h3>Messages</h3>
                                <small>
                                    @if ($unreadCount > 0)
                                        {{ $unreadCount }} unread
                                    @else
                                        All caught up
                                    @endif
                                </small>
                            </div>

                            <!-- Messages List -->
                            <div class="messages-list">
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
                                            ->limit(5)
                                            ->get();
                                    } else {
                                        $admin = \App\Models\User::where('role', 'admin')->first();
                                        $conversations = collect([]);
                                        if ($admin) {
                                            $conversations = collect([$admin]);
                                        }
                                    }
                                @endphp

                                @if ($conversations->count() > 0)
                                    @foreach ($conversations as $user)
                                        @php
                                            $lastMessage =
                                                $user->sentMessages->first() ?? $user->receivedMessages->first();
                                            $userUnreadCount =
                                                auth()->user()->role === 'admin'
                                                    ? $user->unread_count
                                                    : \App\Models\Message::where('receiver_id', auth()->id())
                                                        ->where('sender_id', $user->id)
                                                        ->whereNull('read_at')
                                                        ->count();
                                        @endphp

                                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.messages.show', $user->id) : route('user.messages.index') }}"
                                            class="message-item {{ $userUnreadCount > 0 ? 'message-unread' : '' }}">
                                            <div class="message-avatar">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div class="message-content">
                                                <div class="message-header">
                                                    <span class="message-sender">{{ $user->name }}</span>
                                                    @if ($lastMessage)
                                                        <span class="message-time">
                                                            {{ $lastMessage->created_at->diffForHumans() }}
                                                        </span>
                                                    @endif
                                                </div>
                                                @if ($lastMessage)
                                                    <div class="message-preview">
                                                        @if (auth()->user()->role === 'admin')
                                                            {{ $lastMessage->sender_id === auth()->id() ? 'You: ' : '' }}
                                                        @else
                                                            {{ $lastMessage->sender_id === auth()->id() ? 'You: ' : 'Admin: ' }}
                                                        @endif
                                                        {{ Str::limit($lastMessage->message, 40) }}
                                                    </div>
                                                @else
                                                    <div class="message-preview text-gray-400">
                                                        No messages yet
                                                    </div>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="no-messages">
                                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1" class="text-gray-400 mx-auto">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                        </svg>
                                        <p>No conversations yet</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Messages Footer -->
                            <div class="messages-footer">
                                @if (auth()->user()->role === 'admin')
                                @else
                                    <a href="{{ route('user.messages.index') }}" class="view-all-link">
                                        Go to messages
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>


                    <!-- Mobile Hamburger -->
                    <button @click="open = ! open" class="mobile-menu-button">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path x-show="!open" d="M3 12h18M3 6h18M3 18h18"></path>
                            <path x-show="open" d="M18 6L6 18M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            @endauth
        </div>

        <!-- Mobile Navigation Menu -->
        @auth
            @if (Auth::user()->role === 'admin')
                <div :class="{ 'active': open }" class="mobile-menu">
                    <!-- Add Messages to Mobile Menu -->

                    <a href="{{ route('admin.dashboard') }}"
                        class="mobile-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        {{ __('Rooms') }}
                    </a>
                    <a href="{{ route('admin.customer') }}"
                        class="mobile-nav-link {{ request()->routeIs('admin.customer') ? 'active' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        {{ __('Tenants') }}
                    </a>
                    <a href="{{ route('admin.payments.index') }}"
                        class="mobile-nav-link {{ request()->routeIs('admin.payments.index') ? 'active' : '' }}">
                        {{ __('₱ Payments Records') }}
                    </a>
                    <a href="{{ route('admin.report') }}"
                        class="mobile-nav-link {{ request()->routeIs('admin.report') ? 'active' : '' }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                        </svg>
                        {{ __('Reports') }}
                    </a>

                    <div class="mobile-user-section">
                        <div class="mobile-user-info">
                            <div class="mobile-user-name">{{ Auth::user()->name }}</div>
                            <div class="mobile-user-email">{{ Auth::user()->email }}</div>
                        </div>
                        @if (Auth::user()->role === 'admin')
                            <a href="{{ route('admin.profile.edit') }}" class="mobile-nav-link">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                {{ __('Profile') }}
                            </a>
                        @endif
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="mobile-nav-link" style="width: 100%; text-align: left;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        @endauth
    </div>
</nav>
