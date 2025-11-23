<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Monthly Payments') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (session('success'))
                        <div class="mb-4 rounded bg-green-100 px-4 py-2 text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">
                                        {{ __('Period') }}
                                    </th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">
                                        {{ __('Room') }}
                                    </th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">
                                        {{ __('Type') }}
                                    </th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">
                                        {{ __('Months') }}
                                    </th>

                                    <th class="px-4 py-3 text-left font-medium text-gray-600">
                                        {{ __('Amount') }}
                                    </th>
                                    <th class="px-4 py-3 text-left font-medium text-gray-600">
                                        {{ __('Status') }}
                                    </th>
                                    <th class="px-4 py-3 text-right font-medium text-gray-600">
                                        {{ __('Actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($payments as $payment)
                                    <tr>
                                        <td class="px-4 py-3">
                                            {{ $payment->monthName }} {{ $payment->payment_year }}
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ $payment->booking->room->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-3 text-capitalize">
                                            {{ $payment->payment_type }}
                                        </td>
                                        <td class="px-4 py-3">
                                            {{ $payment->months_covered }}
                                        </td>
                                        <td class="px-4 py-3">
                                            ₱{{ number_format($payment->amount, 2) }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <span
                                                class="px-2 py-1 rounded-full text-xs font-semibold
                                                @class([
                                                    'bg-yellow-100 text-yellow-800' => $payment->status === 'Pending',
                                                    'bg-green-100 text-green-800' => $payment->status === 'Paid',
                                                    'bg-red-100 text-red-800' => $payment->status === 'Overdue',
                                                    'bg-gray-100 text-gray-800' => $payment->status === 'Cancelled',
                                                ])">
                                                {{ $payment->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('client.payments.show', $payment) }}"
                                                class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                {{ __('View') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                            {{ __('No monthly payments found.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
