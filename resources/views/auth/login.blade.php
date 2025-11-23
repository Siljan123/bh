<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <a href="/">Go back</a>
    <!-- Heading -->
    <div class="text-center">
        <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-100">Sign In</h2>
        <p class="mt-2 text-gray-500 dark:text-gray-400">Sign in to your account</p>
    </div>

    <!-- Login Form -->
    <form method="POST" action="{{ route('login') }}" class="mt-6 max-w-md mx-auto px-4 sm:px-0">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email Address</label>
            <input id="email" name="email" type="email" :value="old('email')" required autofocus
                autocomplete="email"
                class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-700 focus:border-green-500 focus:ring focus:ring-green-300 focus:ring-opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
                placeholder="Enter your email">
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                class="mt-2 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-700 focus:border-green-500 focus:ring focus:ring-green-300 focus:ring-opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
                placeholder="Enter your password">
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-500" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <label for="remember_me" class="flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500 dark:border-gray-700 dark:bg-gray-900 dark:focus:ring-green-600 dark:focus:ring-offset-gray-800"
                    name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="text-sm font-medium text-green-600 hover:underline dark:text-green-400">
                    Forgot your password?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="mt-6">
            <button type="submit"
                class="w-full rounded-lg bg-green-600 px-4 py-2 text-white transition-colors duration-300 hover:bg-green-700 focus:outline-none focus:ring focus:ring-green-300 focus:ring-opacity-50">
                Log In
            </button>
        </div>
    </form>

    <!-- Footer -->
    <div class="mt-6 flex items-center justify-center py-4 bg-gray-50 dark:bg-gray-700">
        <p class="text-sm text-gray-600 dark:text-gray-200">
            Don't have an account?
            <a href="{{ route('register') }}"
                class="font-medium text-green-600 hover:underline dark:text-green-400">Register</a>
        </p>
    </div>
</x-guest-layout>
