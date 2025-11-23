<x-appadmin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Customer Payment History') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto mt-20">
        @if ($monthlyHistory->isEmpty())
            <p class="text-gray-600">No payments have been recorded.</p>
        @else
            @foreach ($monthlyHistory as $month => $payments)
                <div class="mb-6 bg-white dark:bg-gray-800 p-4 rounded shadow">
                    <h3 class="text-lg font-bold mb-3">{{ $month }}</h3>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="p-2 text-left">Tenant</th>
                                <th class="p-2 text-left">Room</th>
                                <th class="p-2 text-left">Type</th>
                                <th class="p-2 text-left">Months Covered</th>
                                <th class="p-2 text-left">Amount</th>
                                <th class="p-2 text-left">Date Paid</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr class="border-b">
                                    <td class="p-2">{{ $payment->user->name ?? 'N/A' }}</td>
                                    <td class="p-2">{{ $payment->booking->room->name ?? 'N/A' }}</td>
                                    <td class="p-2 text-capitalize">{{ $payment->payment_type }}</td>
                                    <td class="p-2">{{ $payment->months_covered }}</td>
                                    <td class="p-2">₱{{ number_format($payment->amount, 2) }}</td>
                                    <td class="p-2">
                                        {{ optional($payment->paid_date ?? $payment->updated_at)->format('M d, Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        @endif
    </div>
</x-appadmin-layout>
