@if ($payments->isEmpty())
    <p class="text-gray-500 text-sm">{{ __('No records found.') }}</p>
@else
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('Period') }}</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('Room') }}</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('Type') }}</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('Amount') }}</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('Months') }}</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('Status') }}</th>
                    <th class="px-4 py-2 text-left text-gray-600 font-medium">{{ __('Updated') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ($payments as $payment)
                    <tr>
                        <td class="px-4 py-2">
                            {{ $payment->monthName }} {{ $payment->payment_year }}
                        </td>
                        <td class="px-4 py-2">
                            {{ $payment->booking->room->name ?? 'N/A' }}
                        </td>
                        <td class="px-4 py-2 text-capitalize">
                            {{ $payment->payment_type }}
                        </td>
                        <td class="px-4 py-2">
                            ₱{{ number_format($payment->amount, 2) }}
                        </td>
                        <td class="px-4 py-2">
                            {{ $payment->months_covered }}
                        </td>
                        <td class="px-4 py-2">
                            {{ $payment->status }}
                        </td>
                        <td class="px-4 py-2">
                            {{ optional($payment->updated_at)->format('M d, Y') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

