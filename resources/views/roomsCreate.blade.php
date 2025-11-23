<x-appadmin-layout>

    <x-slot name="header">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-200 leading-tight">
            <span class="flex items-center gap-3">
                <span class="p-2 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-xl shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                Add New Room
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
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 via-emerald-50/30 to-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Main Form Card -->
            <div
                class="bg-white dark:bg-gray-800 rounded-3xl shadow-2xl overflow-hidden border border-gray-100 dark:border-gray-700">

                <!-- Form Header -->
                <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-white/20 backdrop-blur-sm rounded-xl">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                <path d="M9 22V12h6v10" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Create New Room</h3>
                            <p class="text-emerald-100 text-sm mt-1">Fill in the details below to add a new room to your
                                inventory</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <div class="p-8">
                    <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf

                        <!-- Room Name -->
                        <div class="space-y-2">
                            <label for="name"
                                class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-300">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Room Name
                                <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" id="name"
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/20 transition-all duration-200"
                                placeholder="e.g., Room 1, Deluxe Room, Executive Suite..." value="{{ old('name') }}"
                                required>
                            @error('name')
                                <div class="flex items-center gap-2 text-red-600 text-sm mt-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Image Upload -->
                        <div class="space-y-2">
                            <label for="image"
                                class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-300">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Room Image
                                <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="file" name="image" id="image" accept="image/*" class="hidden"
                                    onchange="previewImage(event)" required>
                                <label for="image"
                                    class="flex flex-col items-center justify-center w-full px-6 py-8 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl cursor-pointer bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600 transition-all duration-200 group">
                                    <div id="upload-placeholder" class="text-center">
                                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400 group-hover:text-emerald-500 transition-colors"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path
                                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <p class="mb-2 text-sm text-gray-600 dark:text-gray-400">
                                            <span class="font-semibold text-emerald-600 dark:text-emerald-400">Click to
                                                upload</span> or drag and drop
                                        </p>
                                        <p class="text-xs text-gray-500 dark:text-gray-500">PNG, JPG, JPEG (MAX. 2MB)
                                        </p>
                                    </div>
                                    <div id="image-preview" class="hidden">
                                        <img id="preview-img" class="max-h-64 rounded-lg shadow-lg" alt="Preview">
                                        <p class="mt-3 text-sm text-emerald-600 dark:text-emerald-400 font-medium">
                                            Click to change image</p>
                                    </div>
                                </label>
                            </div>
                            @error('image')
                                <div class="flex items-center gap-2 text-red-600 text-sm mt-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Price and Capacity Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Price -->
                            <div class="space-y-2">
                                <label for="price"
                                    class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Monthly Price
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span
                                        class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400 font-semibold">₱</span>
                                    <input type="number" name="price" id="price" min="500"
                                        step="0.01"
                                        class="w-full pl-8 pr-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/20 transition-all duration-200"
                                        placeholder="0.00" value="{{ old('price') }}" required>
                                </div>
                                @error('price')
                                    <div class="flex items-center gap-2 text-red-600 text-sm mt-2">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Capacity -->
                            <div class="space-y-2">
                                <label for="capacity"
                                    class="flex items-center gap-2 text-sm font-bold text-gray-700 dark:text-gray-300">
                                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    Room Capacity
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number" name="capacity" id="capacity" min="1"
                                        max="6"
                                        class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-white placeholder-gray-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/20 transition-all duration-200"
                                        placeholder="Number of people" value="{{ old('capacity') }}" required>
                                    <span
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400 text-sm">people</span>
                                </div>
                                @error('capacity')
                                    <div class="flex items-center gap-2 text-red-600 text-sm mt-2">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                        </div>

                        <!-- Info Box -->
                        <div
                            class="bg-blue-50 dark:bg-blue-900/20 border-2 border-blue-200 dark:border-blue-800 rounded-xl p-4">
                            <div class="flex gap-3">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                        clip-rule="evenodd" />
                                </svg>
                                <div class="flex-1">
                                    <h4 class="text-sm font-bold text-blue-900 dark:text-blue-200 mb-1">Quick Tips</h4>
                                    <ul class="text-sm text-blue-800 dark:text-blue-300 space-y-1">
                                        <li>• Use clear, descriptive room names</li>
                                        <li>• Upload high-quality images (recommended: 1200x800px)</li>
                                        <li>• Set competitive pricing based on room features</li>
                                        <li>• Ensure capacity matches actual room accommodation</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div
                            class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <button type="submit"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-3 px-8 py-4 bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 group">
                                <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 4v16m8-8H4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>Add Room</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M13 7l5 5m0 0l-5 5m5-5H6" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>

                            <a href="{{ route('admin.dashboard') }}"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-8 py-4 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 font-semibold rounded-xl shadow-md hover:shadow-lg border-2 border-gray-200 dark:border-gray-600 hover:border-gray-300 dark:hover:border-gray-500 transition-all duration-300 transform hover:-translate-y-1">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <span>Cancel</span>
                            </a>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>

</x-appadmin-layout>

<script>
    // Image preview functionality
    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('upload-placeholder').classList.add('hidden');
                document.getElementById('image-preview').classList.remove('hidden');
                document.getElementById('preview-img').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    }

    // Form validation feedback
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input[required]');

        inputs.forEach(input => {
            input.addEventListener('invalid', function(e) {
                e.preventDefault();
                this.classList.add('border-red-500', 'ring-red-500/20');
                this.classList.remove('border-gray-200', 'dark:border-gray-600');
            });

            input.addEventListener('input', function() {
                if (this.validity.valid) {
                    this.classList.remove('border-red-500', 'ring-red-500/20');
                    this.classList.add('border-gray-200', 'dark:border-gray-600');
                }
            });
        });

        // Price input formatting
        const priceInput = document.getElementById('price');
        priceInput.addEventListener('blur', function() {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    });
</script>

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

    /* Custom scrollbar for better UX */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
        background: #10b981;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #059669;
    }
</style>
