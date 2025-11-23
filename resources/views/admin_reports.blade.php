<x-appadmin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">📊 Boarding House Report Card</h2>
    </x-slot>

    <div class="py-8 px-6 bg-gray-100 min-h-screen">
        <div class="bg-white shadow rounded-lg p-6">

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 text-center mb-6">
                <div class="bg-green-100 p-4 rounded">
                    <h3 class="text-sm text-gray-600">Registered Clients</h3>
                    <p class="text-2xl font-bold text-green-700">{{ $totalTenants }}</p>
                </div>

                <div class="bg-green-100 p-4 rounded">
                    <h3 class="text-sm text-gray-600">Pending Bookings</h3>
                    <p class="text-2xl font-bold text-green-700">{{ $pendingBookings }}</p>
                </div>
                <div class="bg-emerald-100 p-4 rounded">
                    <h3 class="text-sm text-gray-600">Total Monthly Income</h3>
                    <p class="text-2xl font-bold text-emerald-700">₱{{ number_format($monthlyIncome, 2) }}</p>
                </div>
                <div class="bg-yellow-100 p-4 rounded">
                    <h3 class="text-sm text-gray-600">Monthly Expenses</h3>
                    <p class="text-2xl font-bold text-yellow-700">₱{{ number_format($monthlyExpenses, 2) }}</p>
                </div>
                <div class="bg-red-500 p-4 rounded">
                    <h3 class="text-sm text-gray-50">Pending Reservations Total Amount</h3>
                    <p class="text-2xl font-bold text-yellow-100">₱{{ number_format($totalAmount) }}</p>
                </div>
                {{-- <div class="bg-red-100 p-4 rounded">
                    <h3 class="text-sm text-gray-600">ROI</h3>
                    <p class="text-2xl font-bold text-red-700">{{ $roi }}%</p>
                </div> --}}
            </div>

            <!-- Bar Chart -->
            <div class="mt-8 mb-12">
                <h3 class="text-lg font-semibold mb-2">Income vs Expenses</h3>
                <canvas id="reportChart" height="150"></canvas>
            </div>

        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const ctx = document.getElementById('reportChart').getContext('2d');
            const labels = @json($chartData['labels']);
            const data = @json($chartData['data']);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Boarding House Report',
                        data: data,
                        backgroundColor: ['#10b981', '#facc15'],
                        borderColor: ['#047857', '#ca8a04'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return '₱' + context.raw.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value;
                                }
                            }
                        }
                    }
                }
            });
        });

        // ✅ Print Only the Table
        function printTable() {
            let printContent = document.getElementById('printArea').outerHTML;
            let originalContent = document.body.innerHTML;
            document.body.innerHTML = `
                <h2 style="text-align:center;">📊 Boarding House Report</h2>
                ${printContent}
            `;
            window.print();
            document.body.innerHTML = originalContent;
            window.location.reload();
        }
    </script>

    <!-- ✅ Print Styling -->
    <style>
        @media print {
            body {
                background: white !important;
            }

            button,
            input,
            canvas {
                display: none !important;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 14px;
            }

            th,
            td {
                border: 1px solid #999;
                padding: 6px;
            }

            th {
                background: #f2f2f2;
            }
        }
    </style>

</x-appadmin-layout>
