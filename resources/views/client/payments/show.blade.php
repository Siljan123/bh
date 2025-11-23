<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Payment Details') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-4">
                    <h3 class="text-lg font-semibold">
                        {{ $payment->monthName }} {{ $payment->payment_year }}
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">{{ __('Room') }}</p>
                            <p>{{ $payment->booking->room->name ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500">{{ __('Amount') }}</p>
                            <p>₱{{ number_format($payment->amount, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">{{ __('Payment Type') }}</p>
                            <p class="text-capitalize">{{ $payment->payment_type }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">{{ __('Months Covered') }}</p>
                            <p>{{ $payment->months_covered }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">{{ __('Status') }}</p>
                            <p>{{ $payment->status }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">{{ __('Payment Method') }}</p>
                            <p>{{ $payment->payment_method ?? __('Not provided') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">{{ __('Reference Number') }}</p>
                            <p>{{ $payment->reference_number ?? __('Not provided') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">{{ __('Notes') }}</p>
                            <p>{{ $payment->notes ?? __('None') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if ($payment->status !== 'Paid')
                <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <form action="{{ route('client.payments.submit', $payment) }}" method="POST"
                        class="p-6 space-y-4">
                        @csrf

                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                            {{ __('Submit Payment Details') }}
                        </h3>

                        <div>
                            <label for="payment_method"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('Payment Method') }}
                            </label>
                            <input id="payment_method" name="payment_method" type="text"
                                value="{{ old('payment_method', $payment->payment_method) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                            @error('payment_method')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="reference_number"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('Reference Number') }}
                            </label>
                            <input id="reference_number" name="reference_number" type="text"
                                value="{{ old('reference_number', $payment->reference_number) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('reference_number')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('Notes') }}
                            </label>
                            <textarea id="notes" name="notes" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $payment->notes) }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <x-primary-button>
                                {{ __('Submit For Verification') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
