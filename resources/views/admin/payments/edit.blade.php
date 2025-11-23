<x-appadmin-layout>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @section('title', 'Edit Advance Payment')

    <div class="min-h-screen bg-gray-100 p-6">

        @if (session('duplicate'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Duplicate Payment',
                    text: "{{ session('duplicate') }}",
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                });
            </script>
        @endif
        <div class="max-w-4xl mx-auto mt-20">

            <!-- Card -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">

                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                    <h3 class="text-xl font-semibold text-gray-800">Edit Advance Payment</h3>
                    <a href="{{ route('admin.payments.index') }}"
                        class="px-4 py-2 rounded-md text-sm bg-gray-200 hover:bg-gray-300 text-gray-700 transition">
                        Back to List
                    </a>
                </div>

                <div class="p-6 space-y-6">

                    <!-- Info Alert -->
                    <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-md text-sm flex gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M12 18a9 9 0 110-18 9 9 0 010 18z" />
                        </svg>
                        Editing is limited to <b>advance payments</b>. Adjust the amount, date, or notes.
                    </div>

                    <!-- Details -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="font-medium text-gray-600">Tenant</p>
                            <p class="text-gray-900">{{ $payment->user->name }}</p>
                        </div>

                        <div>
                            <p class="font-medium text-gray-600">Room</p>
                            <p class="text-gray-900">{{ $payment->booking->room->name ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <!-- Form -->
                    <form action="{{ route('admin.payments.update', $payment) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Month + Year -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <!-- Month -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Month *</label>
                                <select name="payment_month"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                                               focus:ring-blue-500 focus:border-blue-500 transition">
                                    @foreach (range(1, 12) as $m)
                                        <option value="{{ $m }}"
                                            {{ $payment->payment_month == $m ? 'selected' : '' }}>
                                            {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Year -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Year *</label>
                                <select name="payment_year"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                                               focus:ring-blue-500 focus:border-blue-500 transition">
                                    @foreach (range(date('Y') - 5, date('Y') + 5) as $year)
                                        <option value="{{ $year }}"
                                            {{ $payment->payment_year == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        <!-- Amount -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Amount *</label>
                            <input type="number" name="amount" value="{{ old('amount', $payment->amount) }}"
                                step="0.01" min="0"
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                                       focus:ring-blue-500 focus:border-blue-500 transition">
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                            <textarea name="notes" rows="3"
                                class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 
                                       focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="Optional remarks">{{ old('notes', $payment->notes) }}</textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                            <a href="{{ route('admin.payments.index') }}"
                                class="px-5 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-700 transition">
                                Cancel
                            </a>

                            <button type="submit"
                                class="px-6 py-2 rounded-lg bg-green-600 hover:bg-green-700 text-white font-medium shadow-md transition">
                                Save Changes
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

</x-appadmin-layout>
