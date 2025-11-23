<x-app-layout>
    <x-slot name="header">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 leading-tight">
            <span class="flex items-center gap-3">

                Available Rooms
            </span>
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

    <div class="py-12 bg-gradient-to-br from-gray-50 via-green-50/30 to-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($rooms->isEmpty())
                <!-- No Rooms Available State -->
                <div class="flex flex-col items-center justify-center py-20 px-4">
                    <div
                        class="bg-white rounded-3xl shadow-xl p-12 max-w-2xl w-full text-center border border-gray-100">

                        <!-- Icon -->
                        <div class="mb-6 flex justify-center">
                            <div class="p-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full">
                                <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor"
                                    stroke-width="1.5" viewBox="0 0 24 24">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <path d="M9 22V12h6v10"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Title -->
                        <h3 class="text-3xl font-bold text-gray-800 mb-4">
                            No Rooms Available
                        </h3>

                        <!-- Description -->
                        <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                            All our rooms are currently occupied. Please check back later or contact us to be notified
                            when a room becomes available.
                        </p>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <button onclick="window.location.reload()"
                                class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 transform hover:-translate-y-0.5">
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                        </path>
                                    </svg>
                                    Refresh Page
                                </span>
                            </button>
                        </div>

                    </div>
                </div>
            @else
                <!-- Room Grid -->
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ($rooms as $room)
                        <div
                            class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden group border border-gray-100 transform hover:-translate-y-2">

                            <!-- Top Image -->
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">

                                <!-- Gradient Overlay -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-90">
                                </div>

                                <!-- Featured Badge -->
                                <div
                                    class="absolute top-4 left-4 bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-lg backdrop-blur-sm flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                        </path>
                                    </svg>
                                    Featured
                                </div>

                                <!-- Price Tag -->
                                <div
                                    class="absolute top-4 right-4 bg-white/95 backdrop-blur-sm text-gray-800 px-4 py-2 rounded-xl shadow-lg">
                                    <p class="text-xs text-gray-500 font-medium">Starting at</p>
                                    <p class="text-lg font-bold text-green-600">₱{{ number_format($room->price, 2) }}
                                    </p>
                                    <p class="text-xs text-gray-500">per month</p>
                                </div>
                            </div>

                            <!-- Room Content -->
                            <div class="p-6">

                                <!-- Title -->
                                <h3
                                    class="text-2xl font-bold text-gray-800 group-hover:text-green-600 transition-colors duration-300 mb-4">
                                    {{ $room->name }}
                                </h3>

                                <!-- Details -->
                                <div class="flex flex-col gap-3 mb-6">

                                    <div
                                        class="flex items-center gap-3 p-3 bg-gradient-to-r from-green-50 to-green-50/50 rounded-xl">
                                        <span class="p-2 bg-green-500 text-white rounded-lg shadow-md">
                                            <svg width="20" height="20" fill="none" stroke="currentColor"
                                                stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg>
                                        </span>
                                        <div>
                                            <p class="text-xs text-gray-500 font-medium">Capacity</p>
                                            <p class="text-sm font-bold text-gray-800">{{ $room->capacity }} people</p>
                                        </div>
                                    </div>

                                    @if ($room->description)
                                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                                            <span class="p-2 bg-gray-200 text-gray-600 rounded-lg shadow-sm mt-0.5">
                                                <svg width="20" height="20" fill="none" stroke="currentColor"
                                                    stroke-width="2" viewBox="0 0 24 24">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <path d="M12 16v-4"></path>
                                                    <path d="M12 8h.01"></path>
                                                </svg>
                                            </span>
                                            <p class="text-sm text-gray-600 leading-relaxed">
                                                {{ Str::limit($room->description, 60) }}</p>
                                        </div>
                                    @endif

                                </div>

                                <!-- Book Now Button -->
                                <a href="{{ route('bookings.index') }}"
                                    class="w-full inline-block text-center py-4 px-6 rounded-xl 
                                    bg-gradient-to-r from-green-500 to-green-600 text-white font-bold shadow-lg 
                                    hover:from-green-600 hover:to-green-700 hover:shadow-xl 
                                    transition-all duration-300 transform hover:-translate-y-1 group/btn">
                                    <span class="flex items-center justify-center gap-2">
                                        <span>Book Now</span>
                                        <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                        </svg>
                                    </span>
                                </a>

                            </div>

                        </div>
                    @endforeach

                </div>
            @endif

        </div>
    </div>
</x-app-layout>
