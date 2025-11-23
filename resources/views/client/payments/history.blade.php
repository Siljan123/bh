<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Monthly Payment History') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <section class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="p-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-500">
                            View all payments including deposits and cash advances.
                        </p>
                    </div>
                    <a href="{{ route('client.payments.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-emerald-500 text-white text-sm font-semibold rounded hover:bg-emerald-600">
                        Go to Payments List
                    </a>
                </div>
            </section>

            <section class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-green-600 mb-4">{{ __('Paid Payments') }}</h3>
                    @include('client.payments.partials.list', ['payments' => $paidPayments])
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
