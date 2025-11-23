<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 leading-tight">
            <span class="flex items-center gap-3">
                <span class="p-2 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                My Bookings
            </span>
        </h2>

        @if (session('success'))
            <div
                class="mt-4 p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl shadow-lg animate-fade-in">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 p-4 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl shadow-lg">
                @foreach ($errors->all() as $error)
                    <div class="flex items-center gap-3 mb-2 last:mb-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        <p>{{ $error }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 via-blue-50/30 to-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($bookings->isEmpty())
                <!-- Empty State -->
                <div class="flex flex-col items-center justify-center py-20">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-12 max-w-2xl w-full text-center border border-gray-100 dark:border-gray-700">

                        <!-- Icon -->
                        <div class="mb-6 flex justify-center">
                            <div
                                class="p-6 bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900/30 dark:to-blue-800/30 rounded-full">
                                <svg class="w-20 h-20 text-blue-500 dark:text-blue-400" fill="none"
                                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>

                        <!-- Title -->
                        <h3 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-4">
                            No Bookings Yet
                        </h3>

                        <!-- Description -->
                        <p class="text-gray-600 dark:text-gray-400 text-lg mb-8 leading-relaxed">
                            You haven't made any room bookings yet. Browse our available rooms and make your first
                            booking today!
                        </p>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                Browse Rooms
                            </a>

                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 font-semibold rounded-xl shadow-md hover:shadow-lg border-2 border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500 transition-all duration-300 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                Back to Dashboard
                            </a>
                        </div>

                    </div>
                </div>
            @else
                <!-- Bookings Summary Cards -->
                <div class="grid gap-6 md:grid-cols-3 mb-8">
                    @php
                        $totalBookings = $bookings->count();
                        $pendingBookings = $bookings->where('status', 'Pending')->count();
                        $paidBookings = $bookings->where('status', 'Paid')->count();
                        $cancelledBookings = $bookings->where('status', 'Cancelled')->count();
                    @endphp

                    <!-- Total Bookings -->
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Total Bookings</p>
                                <p class="text-3xl font-bold text-gray-800 dark:text-gray-200">{{ $totalBookings }}</p>
                            </div>
                            <div
                                class="p-4 bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900/30 dark:to-blue-800/30 rounded-xl">
                                <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Bookings -->
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Pending</p>
                                <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">
                                    {{ $pendingBookings }}</p>
                            </div>
                            <div
                                class="p-4 bg-gradient-to-br from-yellow-100 to-yellow-200 dark:from-yellow-900/30 dark:to-yellow-800/30 rounded-xl">
                                <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Active Bookings -->
                    <div
                        class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Active</p>
                                <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $paidBookings }}</p>
                            </div>
                            <div
                                class="p-4 bg-gradient-to-br from-green-100 to-green-200 dark:from-green-900/30 dark:to-green-800/30 rounded-xl">
                                <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bookings Table -->
                <div
                    class="bg-white dark:bg-gray-800 shadow-2xl rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-700">

                    <!-- Table Header -->
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-white">Your Bookings</h3>
                                <p class="text-blue-100 mt-1">Manage and track your room reservations</p>
                            </div>
                            <div
                                class="hidden md:flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-xl">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M4 6h16M4 10h16M4 14h16M4 18h16" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                <span class="text-white font-semibold">{{ $bookings->count() }}
                                    Record{{ $bookings->count() > 1 ? 's' : '' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Table Container -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead
                                class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 sticky top-0 z-10">
                                <tr class="text-gray-700 dark:text-gray-300">
                                    <th class="px-6 py-5 text-left font-bold uppercase tracking-wider text-xs">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            Booking ID
                                        </div>
                                    </th>
                                    <th class="px-6 py-5 text-left font-bold uppercase tracking-wider text-xs">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            Room Name
                                        </div>
                                    </th>
                                    <th class="px-6 py-5 text-left font-bold uppercase tracking-wider text-xs">
                                        <div class="flex items-center gap-2">
                                            ₱ Price
                                        </div>
                                    </th>
                                    <th class="px-6 py-5 text-left font-bold uppercase tracking-wider text-xs">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            Booked Date
                                        </div>
                                    </th>
                                    <th class="px-6 py-5 text-center font-bold uppercase tracking-wider text-xs">
                                        <div class="flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M12 6v6l4 2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            Status
                                        </div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                @foreach ($bookings as $booking)
                                    <tr
                                        class="hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent dark:hover:from-gray-700/50 dark:hover:to-transparent transition-all duration-200">

                                        <!-- Booking ID -->
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400"
                                                        fill="none" stroke="currentColor" stroke-width="2"
                                                        viewBox="0 0 24 24">
                                                        <path
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                                <span
                                                    class="font-mono font-bold text-gray-800 dark:text-gray-200">#{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                                            </div>
                                        </td>

                                        <!-- Room Name -->
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="p-2 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg">
                                                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400"
                                                        fill="none" stroke="currentColor" stroke-width="2"
                                                        viewBox="0 0 24 24">
                                                        <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M9 22V12h6v10" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-gray-900 dark:text-gray-100">
                                                        {{ $booking->room->name }}</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Capacity:
                                                        {{ $booking->room->capacity }} people</p>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Price -->
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="text-lg font-bold text-emerald-600 dark:text-emerald-400">₱{{ number_format($booking->room->price, 2) }}</span>
                                                <span class="text-xs text-gray-500 dark:text-gray-400">/month</span>
                                            </div>
                                        </td>

                                        <!-- Booked Date -->
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-gray-400" fill="none"
                                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                                        {{ $booking->created_at->format('M d, Y') }}</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                                        {{ $booking->created_at->diffForHumans() }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Status -->
                                        <td class="px-6 py-5 text-center">
                                            @if ($booking->status === 'Pending')
                                                <span
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-yellow-100 to-yellow-50 dark:from-yellow-900/30 dark:to-yellow-900/20 text-yellow-700 dark:text-yellow-400 rounded-full text-sm font-bold border border-yellow-200 dark:border-yellow-700 shadow-sm">
                                                    <svg class="w-4 h-4 animate-spin" fill="none"
                                                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path
                                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                    Pending
                                                </span>
                                            @elseif($booking->status === 'Paid')
                                                <span
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-100 to-green-50 dark:from-green-900/30 dark:to-green-900/20 text-green-700 dark:text-green-400 rounded-full text-sm font-bold border border-green-200 dark:border-green-700 shadow-sm">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                    Paid
                                                </span>
                                            @elseif($booking->status === 'Cancelled')
                                                <span
                                                    class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-100 to-red-50 dark:from-red-900/30 dark:to-red-900/20 text-red-700 dark:text-red-400 rounded-full text-sm font-bold border border-red-200 dark:border-red-700 shadow-sm">
                                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                            clip-rule="evenodd" />
                                                    </svg>
                                                    Cancelled
                                                </span>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer -->
                    <div
                        class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 px-8 py-4 border-t border-gray-200 dark:border-gray-600">
                        <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400">
                            <span class="font-medium">Showing {{ $bookings->count() }} of {{ $bookings->count() }}
                                booking{{ $bookings->count() > 1 ? 's' : '' }}</span>
                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center gap-2 font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition-colors group">
                                <span>Book Another Room</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M13 7l5 5m0 0l-5 5m5-5H6" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
</style>
