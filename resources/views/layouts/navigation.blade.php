<nav x-data="{ open: false }"
    class="backdrop-blur-xl bg-white/90 dark:bg-gray-800/90 border-b border-gray-200 dark:border-gray-700 shadow-lg sticky top-0 z-50">

    <!-- Main container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- LEFT NAV -->
            <div class="flex items-center space-x-6">

                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div
                        class="p-2.5 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-lg group-hover:shadow-xl group-hover:scale-105 transition-all duration-300 text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M9 22V12h6v10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <span
                        class="hidden lg:block text-xl font-bold bg-gradient-to-r from-emerald-600 to-emerald-500 bg-clip-text text-transparent">
                        BoardingHouse
                    </span>
                </a>

                <!-- Desktop links -->
                <div class="hidden sm:flex space-x-2">

                    <!-- Rooms -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="group relative flex items-center gap-2 px-4 py-2.5 rounded-xl hover:bg-gradient-to-r hover:from-emerald-500 hover:to-emerald-600 hover:text-white transition-all duration-300 font-medium">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke-linecap="round"
                                stroke-linejoin="round" />
                            <path d="M9 22V12h6v10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Rooms</span>
                        @if (request()->routeIs('dashboard'))
                            <span
                                class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-8 h-1 bg-emerald-500 rounded-full"></span>
                        @endif
                    </x-nav-link>

                    <!-- Book Now -->
                    <x-nav-link :href="route('book.dashboard')" :active="request()->routeIs('book.dashboard')"
                        class="group relative flex items-center gap-2 px-4 py-2.5 rounded-xl hover:bg-gradient-to-r hover:from-emerald-500 hover:to-emerald-600 hover:text-white transition-all duration-300 font-medium">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M9 11h6m-6 4h4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Book Now</span>
                        @if (request()->routeIs('book.dashboard'))
                            <span
                                class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-8 h-1 bg-emerald-500 rounded-full"></span>
                        @endif
                    </x-nav-link>

                    <!-- Payments -->
                    <x-nav-link :href="route('client.payments.history')" :active="request()->routeIs('client.payments.*')"
                        class="group relative flex items-center gap-2 px-4 py-2.5 rounded-xl hover:bg-gradient-to-r hover:from-emerald-500 hover:to-emerald-600 hover:text-white transition-all duration-300 font-medium">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3v-8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Payments Records</span>
                        @if (request()->routeIs('client.payments.*'))
                            <span
                                class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-8 h-1 bg-emerald-500 rounded-full"></span>
                        @endif
                    </x-nav-link>

                </div>
            </div>

            <!-- RIGHT USER MENU -->
            <div class="hidden sm:flex items-center space-x-3">

                <!-- Messages Dropdown -->
                <div class="relative" x-data="{ messagesOpen: false }">
                    <button @click="messagesOpen = !messagesOpen"
                        class="relative p-2.5 text-gray-600 dark:text-gray-300 hover:text-emerald-600 dark:hover:text-emerald-400 transition-all duration-300 rounded-xl hover:bg-emerald-50 dark:hover:bg-gray-700 group">
                        <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none"
                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        @php
                            $unreadCount = \App\Models\Message::where('receiver_id', auth()->id())
                                ->where('sender_id', \App\Models\User::where('role', 'admin')->first()->id ?? 0)
                                ->whereNull('read_at')
                                ->count();
                        @endphp
                        @if ($unreadCount > 0)
                            <span
                                class="absolute -top-0.5 -right-0.5 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse text-[10px] font-bold shadow-lg">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Messages Dropdown Menu -->
                    <div x-show="messagesOpen" @click.away="messagesOpen = false"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="transform opacity-0 scale-95 -translate-y-2"
                        x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="transform opacity-0 scale-95 -translate-y-2"
                        class="absolute right-0 mt-3 w-96 bg-white dark:bg-gray-800 rounded-2xl shadow-2xl border border-gray-200 dark:border-gray-700 z-50 overflow-hidden"
                        style="display: none;">

                        <!-- Messages Header -->
                        <div
                            class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-emerald-50 to-emerald-50/50 dark:from-gray-700 dark:to-gray-700/50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-emerald-500 rounded-lg">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Messages</h3>
                                </div>
                                @if ($unreadCount > 0)
                                    <span
                                        class="px-3 py-1 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white text-xs font-bold rounded-full shadow-md">
                                        {{ $unreadCount }} new
                                    </span>
                                @else
                                    <span
                                        class="flex items-center gap-2 text-sm text-emerald-600 dark:text-emerald-400 font-semibold">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        All caught up
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Messages List -->
                        <div class="max-h-[400px] overflow-y-auto">
                            @php
                                $admin = \App\Models\User::where('role', 'admin')->first();
                                $conversations = collect([]);
                                if ($admin) {
                                    $conversations = collect([$admin]);
                                }
                            @endphp

                            @if ($conversations->count() > 0)
                                @foreach ($conversations as $user)
                                    @php
                                        $lastMessage = \App\Models\Message::where(function ($query) use ($user) {
                                            $query->where('sender_id', auth()->id())->where('receiver_id', $user->id);
                                        })
                                            ->orWhere(function ($query) use ($user) {
                                                $query
                                                    ->where('sender_id', $user->id)
                                                    ->where('receiver_id', auth()->id());
                                            })
                                            ->latest()
                                            ->first();

                                        $userUnreadCount = \App\Models\Message::where('receiver_id', auth()->id())
                                            ->where('sender_id', $user->id)
                                            ->whereNull('read_at')
                                            ->count();
                                    @endphp

                                    <a href="{{ route('user.messages.index') }}"
                                        class="flex items-center px-6 py-4 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-transparent dark:hover:from-gray-700/50 dark:hover:to-transparent border-b border-gray-100 dark:border-gray-700 last:border-b-0 transition-all duration-200 group">

                                        <!-- User Avatar -->
                                        <div class="flex-shrink-0 relative">
                                            <div
                                                class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg group-hover:scale-105 transition-transform">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            @if ($userUnreadCount > 0)
                                                <span
                                                    class="absolute -top-1 -right-1 bg-gradient-to-r from-red-500 to-red-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center animate-pulse text-[10px] font-bold shadow-lg">
                                                    {{ $userUnreadCount }}
                                                </span>
                                            @endif
                                            <span
                                                class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-400 border-2 border-white dark:border-gray-800 rounded-full"></span>
                                        </div>

                                        <!-- Conversation Info -->
                                        <div class="ml-4 flex-1 min-w-0">
                                            <div class="flex items-center justify-between mb-1">
                                                <p class="text-sm font-bold text-gray-900 dark:text-white truncate">
                                                    {{ $user->name }}
                                                </p>
                                                @if ($lastMessage)
                                                    <span
                                                        class="text-xs text-gray-500 dark:text-gray-400 flex-shrink-0 ml-2 font-medium">
                                                        {{ $lastMessage->created_at->diffForHumans(null, true) }}
                                                    </span>
                                                @endif
                                            </div>

                                            @if ($lastMessage)
                                                <div class="flex items-center gap-2">
                                                    @if ($lastMessage->sender_id === auth()->id())
                                                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0"
                                                            fill="none" stroke="currentColor" stroke-width="2"
                                                            viewBox="0 0 24 24">
                                                            <path d="M5 13l4 4L19 7" stroke-linecap="round"
                                                                stroke-linejoin="round" />
                                                        </svg>
                                                    @endif
                                                    <p
                                                        class="text-sm text-gray-600 dark:text-gray-300 truncate {{ $userUnreadCount > 0 ? 'font-semibold' : '' }}">
                                                        {{ Str::limit($lastMessage->message, 40) }}
                                                    </p>
                                                </div>
                                            @else
                                                <p class="text-sm text-gray-500 dark:text-gray-400 italic">No messages
                                                    yet</p>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            @else
                                <!-- Empty State -->
                                <div class="px-6 py-12 text-center">
                                    <div
                                        class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full mb-4">
                                        <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none"
                                            stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path
                                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <p class="text-gray-600 dark:text-gray-400 font-medium mb-2">No messages yet</p>
                                    <p class="text-gray-500 dark:text-gray-500 text-sm mb-4">Start a conversation with
                                        the admin</p>
                                    <a href="{{ route('user.messages.index') }}"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white rounded-lg hover:from-emerald-600 hover:to-emerald-700 transition-all duration-300 shadow-md hover:shadow-lg text-sm font-semibold">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        Start Conversation
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Footer -->
                        <div
                            class="px-6 py-3 bg-gray-50 dark:bg-gray-700/50 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('user.messages.index') }}"
                                class="flex items-center justify-center gap-2 text-sm font-semibold text-emerald-600 dark:text-emerald-400 hover:text-emerald-700 dark:hover:text-emerald-300 transition-colors group">
                                <span>View All Messages</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M13 7l5 5m0 0l-5 5m5-5H6" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>

                    </div>
                </div>


                <!-- User Dropdown -->
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button
                            class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-gradient-to-r from-gray-100 to-gray-50 dark:from-gray-700 dark:to-gray-600 text-gray-700 dark:text-gray-300 hover:from-emerald-50 hover:to-emerald-100 dark:hover:from-gray-600 dark:hover:to-gray-500 transition-all duration-300 shadow-md hover:shadow-lg group border border-gray-200 dark:border-gray-600">
                            <div
                                class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-lg flex items-center justify-center text-white font-bold shadow-md group-hover:scale-105 transition-transform">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="font-semibold">{{ Str::limit(Auth::user()->name, 15) }}</span>
                            <svg class="w-4 h-4 group-hover:rotate-180 transition-transform duration-300"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.23 7.21a.75.75 0 011.06.02L10 11.258l3.71-4.03a.75.75 0 111.08 1.04l-4.24 4.61a.75.75 0 01-1.08 0L5.21 8.29a.75.75 0 01.02-1.08z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-3 group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>My Profile</span>
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('bookings.details')" class="flex items-center gap-3 group">
                            <svg class="w-5 h-5 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span>My Bookings</span>
                        </x-dropdown-link>

                        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="flex items-center gap-3 group text-red-600 dark:text-red-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>Log Out</span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- MOBILE BUTTON -->
            <button @click="open = !open"
                class="sm:hidden p-2.5 rounded-xl bg-gradient-to-r from-gray-100 to-gray-50 dark:from-gray-700 dark:to-gray-600 text-gray-700 dark:text-gray-300 hover:from-emerald-50 hover:to-emerald-100 transition-all duration-300 shadow-md border border-gray-200 dark:border-gray-600">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" stroke-width="2">
                    <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round"
                        stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                        stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div :class="{ 'block': open, 'hidden': !open }"
        class="hidden sm:hidden bg-gradient-to-b from-white to-gray-50 dark:from-gray-900 dark:to-gray-800 border-t border-gray-200 dark:border-gray-700 shadow-xl">

        <div class="py-4 space-y-2 px-4">

            <!-- Messages in Mobile Menu -->
            <a href="{{ route('user.messages.index') }}"
                class="flex items-center justify-between px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-transparent dark:hover:from-gray-700 dark:hover:to-transparent rounded-xl transition-all duration-300 group">
                <div class="flex items-center gap-3">
                    <div
                        class="p-2 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-lg group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <span class="font-semibold">Messages</span>
                </div>
                @if ($unreadCount > 0)
                    <span
                        class="bg-gradient-to-r from-red-500 to-red-600 text-white text-xs rounded-full h-6 w-6 flex items-center justify-center animate-pulse font-bold shadow-lg">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center gap-3 group">
                <div
                    class="p-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-lg group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/30 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>
                <span class="font-semibold">Rooms</span>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('book.dashboard')" :active="request()->routeIs('book.dashboard')" class="flex items-center gap-3 group">
                <div
                    class="p-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-lg group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/30 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <span class="font-semibold">Book Now</span>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('bookings.details')" :active="request()->routeIs('bookings.details')" class="flex items-center gap-3 group">
                <div
                    class="p-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-lg group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/30 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <span class="font-semibold">My Bookings</span>
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('client.payments.history')" :active="request()->routeIs('client.payments.*')" class="flex items-center gap-3 group">
                <div
                    class="p-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-lg group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/30 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3v-8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <span class="font-semibold">Payments Records</span>
            </x-responsive-nav-link>

        </div>

        <!-- USER INFO + LOGOUT -->
        <div class="border-t border-gray-200 dark:border-gray-700 py-4 px-4 bg-gray-50 dark:bg-gray-800/50">

            <!-- User Info Card -->
            <div
                class="flex items-center gap-3 px-4 py-3 bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-gray-800 dark:text-gray-200 font-bold text-base truncate">
                        {{ Auth::user()->name }}
                    </div>
                    <div class="text-gray-500 text-sm dark:text-gray-400 truncate">
                        {{ Auth::user()->email }}
                    </div>
                </div>
            </div>

            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="flex items-center gap-3 group">
                    <div
                        class="p-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-lg group-hover:bg-emerald-100 dark:group-hover:bg-emerald-900/30 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <span class="font-semibold">Profile Settings</span>
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                        class="flex items-center gap-3 group text-red-600 dark:text-red-400">
                        <div
                            class="p-2 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-lg group-hover:bg-red-100 dark:group-hover:bg-red-900/30 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <span class="font-semibold">Log Out</span>
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>

    </div>
</nav>

<!-- Enhanced JavaScript for real-time message polling -->
<script>
    // Real-time message count polling with visual feedback
    function startMessagePolling() {
        let previousCount = {{ $unreadCount }};

        setInterval(async () => {
            try {
                const response = await fetch('/api/messages/unread-count', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    const currentCount = data.unread_count || 0;

                    // Update badge counts
                    const badges = document.querySelectorAll('[data-unread-badge]');
                    badges.forEach(badge => {
                        badge.textContent = currentCount > 9 ? '9+' : currentCount;
                        badge.style.display = currentCount > 0 ? 'flex' : 'none';
                    });

                    // Show notification if new messages arrived
                    if (currentCount > previousCount) {
                        showNewMessageNotification();
                    }

                    previousCount = currentCount;
                }
            } catch (error) {
                console.error('Message polling error:', error);
            }
        }, 15000); // Poll every 15 seconds
    }

    // Show subtle notification for new messages
    function showNewMessageNotification() {
        // Create notification element
        const notification = document.createElement('div');
        notification.className =
            'fixed top-20 right-4 bg-gradient-to-r from-emerald-500 to-emerald-600 text-white px-6 py-4 rounded-xl shadow-2xl z-50 flex items-center gap-3 animate-slide-in';
        notification.innerHTML = `
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div>
                <p class="font-bold">New Message</p>
                <p class="text-sm text-emerald-100">You have a new message from admin</p>
            </div>
        `;

        document.body.appendChild(notification);

        // Remove after 4 seconds
        setTimeout(() => {
            notification.style.animation = 'slide-out 0.3s ease-out forwards';
            setTimeout(() => notification.remove(), 300);
        }, 4000);
    }

    // Start polling when page loads
    document.addEventListener('DOMContentLoaded', function() {
        startMessagePolling();

        // Listen for new message events
        window.addEventListener('new-message', function() {
            // Refresh the page to update message counts
            setTimeout(() => location.reload(), 500);
        });
    });

    // Function to trigger when a new message is sent/received
    function notifyNewMessage() {
        window.dispatchEvent(new CustomEvent('new-message'));
    }
</script>

<!-- Add custom animations -->
<style>
    @keyframes slide-in {
        from {
            transform: translateX(400px);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slide-out {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }

    .animate-slide-in {
        animation: slide-in 0.3s ease-out forwards;
    }

    @keyframes fade-in {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
</style>
