<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 flex items-center gap-3">
            Room Booking
        </h2>

        @if (session('success'))
            <div
                class="mt-4 p-4 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl shadow-lg animate-fade-in">
                <div class="flex items-center gap-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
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
                            <path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p>{{ $error }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 via-green-50/30 to-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($rooms->isEmpty())
                <!-- No Rooms Available State -->
                <div class="flex flex-col items-center justify-center py-20">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl p-12 max-w-2xl w-full text-center border border-gray-100 dark:border-gray-700">

                        <!-- Icon -->
                        <div class="mb-6 flex justify-center">
                            <div
                                class="p-6 bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-600 rounded-full">
                                <svg class="w-20 h-20 text-gray-400 dark:text-gray-500" fill="none"
                                    stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <path d="M9 22V12h6v10"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Title -->
                        <h3 class="text-3xl font-bold text-gray-800 dark:text-gray-200 mb-4">
                            No Rooms to Book
                        </h3>

                        <!-- Description -->
                        <p class="text-gray-600 dark:text-gray-400 text-lg mb-8 leading-relaxed">
                            There are currently no rooms available for booking. Please check back later or contact the
                            administrator.
                        </p>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('dashboard') }}"
                                class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 transform hover:-translate-y-0.5">
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    </svg>
                                    View All Rooms
                                </span>
                            </a>
                        </div>

                    </div>
                </div>
            @else
                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf

                    <div
                        class="bg-white dark:bg-gray-800 shadow-2xl rounded-3xl overflow-hidden border border-gray-100 dark:border-gray-700">

                        <!-- Header Section -->
                        <div class="bg-gradient-to-r from-green-500 to-green-600 px-8 py-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-2xl font-bold text-white">Select Your Room</h3>
                                    <p class="text-green-100 mt-1">Choose from available rooms below</p>
                                </div>
                                <div
                                    class="hidden md:flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-xl">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                    <span class="text-white font-semibold">{{ $rooms->count() }} Rooms</span>
                                </div>
                            </div>
                        </div>

                        <!-- Table Container -->
                        <div class="overflow-x-auto">
                            <div class="max-h-[600px] overflow-y-auto">

                                <table class="min-w-full">
                                    <thead
                                        class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 sticky top-0 z-10 shadow-sm">
                                        <tr class="text-gray-700 dark:text-gray-300">

                                            <th class="px-6 py-5 font-bold text-left uppercase tracking-wider text-xs">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                                    </svg>
                                                    Room Name
                                                </div>
                                            </th>
                                            <th class="px-6 py-5 font-bold text-left uppercase tracking-wider text-xs">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <path
                                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                                        </path>
                                                    </svg>
                                                    Price/Month
                                                </div>
                                            </th>
                                            <th class="px-6 py-5 font-bold text-left uppercase tracking-wider text-xs">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <path
                                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                                        </path>
                                                    </svg>
                                                    Capacity
                                                </div>
                                            </th>
                                            <th class="px-6 py-5 font-bold text-left uppercase tracking-wider text-xs">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    Occupied
                                                </div>
                                            </th>
                                            <th class="px-6 py-5 font-bold text-left uppercase tracking-wider text-xs">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <path d="M12 6v6l4 2"></path>
                                                    </svg>
                                                    Status
                                                </div>
                                            </th>
                                            <th
                                                class="px-6 py-5 font-bold text-center uppercase tracking-wider text-xs">
                                                Select
                                            </th>

                                        </tr>
                                    </thead>

                                    <tbody
                                        class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">

                                        @foreach ($rooms as $room)
                                            @php
                                                $paidCount = $room->bookings()->where('status', 'Paid')->count();
                                                $isFull = $paidCount >= $room->capacity;
                                                $availableSlots = $room->capacity - $paidCount;
                                            @endphp

                                            <tr
                                                class="hover:bg-gradient-to-r hover:from-green-50 hover:to-transparent dark:hover:from-gray-700 dark:hover:to-transparent transition-all duration-200 {{ $isFull ? 'opacity-60' : '' }}">

                                                <td class="px-6 py-5">
                                                    <div class="flex items-center gap-3">
                                                        <div class="p-2 bg-green-100 dark:bg-green-900/30 rounded-lg">
                                                            <svg class="w-5 h-5 text-green-600 dark:text-green-400"
                                                                fill="none" stroke="currentColor" stroke-width="2"
                                                                viewBox="0 0 24 24">
                                                                <path
                                                                    d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                        <div>
                                                            <p class="font-semibold text-gray-900 dark:text-gray-100">
                                                                {{ $room->name }}</p>
                                                            @if (!$isFull)
                                                                <p
                                                                    class="text-xs text-green-600 dark:text-green-400 font-medium">
                                                                    {{ $availableSlots }}
                                                                    slot{{ $availableSlots > 1 ? 's' : '' }} left</p>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="px-6 py-5">
                                                    <div class="flex items-center gap-2">
                                                        <span
                                                            class="text-lg font-bold text-emerald-600 dark:text-emerald-400">₱{{ number_format($room->price, 2) }}</span>
                                                    </div>
                                                </td>

                                                <td class="px-6 py-5">
                                                    <div class="flex items-center gap-2">
                                                        <span
                                                            class="px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-full text-sm font-semibold">
                                                            {{ $room->capacity }}
                                                        </span>
                                                    </div>
                                                </td>

                                                <td class="px-6 py-5">
                                                    <div class="flex items-center gap-2">
                                                        <div
                                                            class="relative w-16 h-2 bg-gray-200 dark:bg-gray-700 rounded-full overflow-hidden">
                                                            <div class="absolute top-0 left-0 h-full bg-gradient-to-r from-green-500 to-green-600 rounded-full transition-all duration-500"
                                                                style="width: {{ ($paidCount / $room->capacity) * 100 }}%">
                                                            </div>
                                                        </div>
                                                        <span
                                                            class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $paidCount }}/{{ $room->capacity }}</span>
                                                    </div>
                                                </td>

                                                <td class="px-6 py-5">
                                                    @if (!$isFull)
                                                        <span
                                                            class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-green-100 to-green-50 dark:from-green-900/30 dark:to-green-900/20 text-green-700 dark:text-green-400 rounded-full text-sm font-bold border border-green-200 dark:border-green-700">
                                                            <svg class="w-4 h-4" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                                    clip-rule="evenodd"></path>
                                                            </svg>
                                                            Available
                                                        </span>
                                                    @else
                                                        <span
                                                            class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-red-100 to-red-50 dark:from-red-900/30 dark:to-red-900/20 text-red-700 dark:text-red-400 rounded-full text-sm font-bold border border-red-200 dark:border-red-700">
                                                            <svg class="w-4 h-4" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                                    clip-rule="evenodd"></path>
                                                            </svg>
                                                            Full
                                                        </span>
                                                    @endif
                                                </td>

                                                <td class="px-6 py-5 text-center">
                                                    <div class="flex justify-center">
                                                        <label
                                                            class="relative inline-flex items-center cursor-pointer {{ $isFull ? 'cursor-not-allowed' : '' }}">
                                                            <input type="radio" name="room_id"
                                                                value="{{ $room->id }}" class="sr-only peer"
                                                                {{ $isFull ? 'disabled' : '' }}>
                                                            <div
                                                                class="w-6 h-6 border-2 border-gray-300 dark:border-gray-600 rounded-full peer-checked:border-green-600 peer-checked:bg-green-600 peer-disabled:bg-gray-200 peer-disabled:border-gray-300 dark:peer-disabled:bg-gray-700 dark:peer-disabled:border-gray-600 transition-all duration-200 flex items-center justify-center">
                                                                <svg class="w-3 h-3 text-white hidden peer-checked:block"
                                                                    fill="currentColor" viewBox="0 0 20 20">
                                                                    <path fill-rule="evenodd"
                                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                        clip-rule="evenodd"></path>
                                                                </svg>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>

                            </div>
                        </div>

                        <!-- Footer with Book Button -->
                        <div
                            class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 px-8 py-6 border-t border-gray-200 dark:border-gray-600">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">

                                <!-- Info Text -->
                                <div class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="font-medium">Select a room to continue with booking</span>
                                </div>

                                <!-- Book Button -->
                                <button type="submit"
                                    class="w-full sm:w-auto px-8 py-4 rounded-xl bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-3 group">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                                        </path>
                                    </svg>
                                    <span>Book Room</span>
                                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                    </svg>
                                </button>

                            </div>
                        </div>

                    </div>
                </form>
            @endif

        </div>
    </div>
</x-app-layout>
