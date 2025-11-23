<x-appadmin-layout>
    @section('title', 'Generate Monthly Payments')

    <style>
        .payment-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 2rem 0;
        }

        .card-modern {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .card-header-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            padding: 1.5rem;
            color: white;
        }

        .card-header-gradient h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 0.5rem;
        }

        .icon-badge {
            background: #3b82f6;
            padding: 0.5rem;
            border-radius: 8px;
            display: inline-flex;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1rem;
        }

        .form-label-modern {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #334155;
            margin-bottom: 0.5rem;
        }

        .form-control-modern {
            width: 100%;
            padding: 0.625rem 0.875rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .form-control-modern:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .btn-modern {
            padding: 0.625rem 1.25rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.875rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary-modern {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .btn-primary-modern:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-secondary-modern {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-secondary-modern:hover {
            background: #e2e8f0;
        }

        .btn-print {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-print:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .btn-edit {
            background: white;
            color: #3b82f6;
            border: 1px solid #3b82f6;
            padding: 0.375rem 0.75rem;
            font-size: 0.8125rem;
        }

        .btn-edit:hover {
            background: #3b82f6;
            color: white;
        }

        .btn-delete {
            background: white;
            color: #ef4444;
            border: 1px solid #ef4444;
            padding: 0.375rem 0.75rem;
            font-size: 0.8125rem;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: white;
        }

        .alert-modern {
            padding: 1rem;
            border-radius: 8px;
            background: #dbeafe;
            border: 1px solid #93c5fd;
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .alert-modern strong {
            color: #1e40af;
        }

        .alert-modern p {
            margin: 0;
            color: #1e40af;
            font-size: 0.875rem;
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }

        .table-modern thead {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        .table-modern th {
            padding: 0.875rem 1rem;
            text-align: left;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .table-modern td {
            padding: 1rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.875rem;
            color: #334155;
        }

        .table-modern tbody tr:hover {
            background: #f8fafc;
        }

        .badge-type {
            padding: 0.25rem 0.625rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
        }

        .badge-monthly {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-advance {
            background: #dcfce7;
            color: #166534;
        }

        .badge-rent {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-deposit {
            background: #fef3c7;
            color: #92400e;
        }

        .text-required {
            color: #ef4444;
        }

        .card-footer-modern {
            padding: 1rem 1.5rem;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        .stats-badge {
            font-size: 0.875rem;
            color: #64748b;
            background: #f1f5f9;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
        }

        /* Print Styles */
        @media print {
            .payment-container {
                background: white !important;
                padding: 0 !important;
                min-height: auto;
            }

            .card-modern {
                box-shadow: none !important;
                border: 1px solid #000 !important;
                border-radius: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .table-modern {
                border: 1px solid #000;
            }

            .table-modern th {
                background: #f8fafc !important;
                color: #000 !important;
                border-bottom: 2px solid #000 !important;
                -webkit-print-color-adjust: exact;
            }

            .table-modern td {
                border-bottom: 1px solid #ddd !important;
            }

            .badge-type {
                border: 1px solid #000;
                background: white !important;
                color: #000 !important;
                -webkit-print-color-adjust: exact;
            }

            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 2rem;
                padding-bottom: 1rem;
                border-bottom: 2px solid #000;
            }

            .print-footer {
                display: block !important;
                text-align: center;
                margin-top: 2rem;
                padding-top: 1rem;
                border-top: 1px solid #000;
                font-size: 0.75rem;
                color: #666;
            }

            .page-break {
                page-break-before: always;
            }

            /* Ensure table doesn't break across pages */
            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }

        .print-header {
            display: none;
        }

        .print-footer {
            display: none;
        }

        .action-buttons {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .print-controls {
            background: #f8fafc;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .print-info {
            font-size: 0.875rem;
            color: #64748b;
        }

        .total-summary {
            background: #f0f9ff;
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .total-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .total-label {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .total-value {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1e40af;
        }
    </style>

    <div class="payment-container">
        <div class="max-w-7xl mx-auto px-4 mt-20">
            <!-- Print Header (only shows when printing) -->
            <div class="print-header">
                <h1 style="margin: 0; font-size: 1.5rem; font-weight: bold;">Payments Record</h1>
                <p style="margin: 0.5rem 0 0 0; color: #666;">Generated on {{ now()->format('F d, Y') }}</p>
            </div>

            <!-- Payments Table Card -->
            <div class="card-modern">
                <!-- Print Controls -->
                <div class="print-controls no-print">
                    <div class="print-info">
                        Showing {{ $payments->count() }} of {{ $payments->total() }} records
                    </div>
                    <div class="action-buttons">
                        <button onclick="exportToPDF()" class="btn-modern btn-print">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2">
                                </path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            Print Records
                        </button>
                    </div>
                </div>

                <!-- Total Summary -->
                <div class="total-summary no-print">
                    <div class="total-item">
                        <span class="total-label">Total Records</span>
                        <span class="total-value">{{ $payments->total() }}</span>
                    </div>
                    <div class="total-item">
                        <span class="total-label">total net income</span>
                        <span class="total-value">₱{{ number_format($payments->sum('amount'), 2) }}</span>
                    </div>
                    <div class="total-item">
                        <span class="total-label">Deposits</span>
                        <span class="total-value">{{ $payments->where('payment_type', 'deposit')->count() }}</span>
                    </div>
                    <div class="total-item">
                        <span class="total-label">Monthly Payments</span>
                        <span class="total-value">{{ $payments->where('payment_type', 'rent')->count() }}</span>
                    </div>

                    <div class="total-item">
                        <span class="total-label">Advance Payments</span>
                        <span class="total-value">{{ $payments->where('payment_type', 'advance')->count() }}</span>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tenant</th>
                                <th>Room</th>
                                <th>Period</th>
                                <th>Type</th>
                                <th>Months</th>
                                <th>Amount</th>
                                <th>Date Paid</th>
                                <th class="no-print" style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $index => $payment)
                                <tr>
                                    <td style="font-weight: 600; color: #64748b;">{{ $index + 1 }}</td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" style="color: #64748b;">
                                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="12" cy="7" r="4"></circle>
                                            </svg>
                                            <strong>{{ $payment->user->name }}</strong>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" style="color: #64748b;">
                                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                            </svg>
                                            {{ $payment->booking->room->name ?? 'N/A' }}
                                        </div>
                                    </td>
                                    <td>{{ $payment->monthName }} {{ $payment->payment_year }}</td>
                                    <td>
                                        <span class="badge-type badge-{{ $payment->payment_type }}">
                                            {{ ucfirst($payment->payment_type) }}
                                        </span>
                                    </td>
                                    <td>{{ $payment->months_covered }}</td>
                                    <td><strong>₱{{ number_format($payment->amount, 2) }}</strong></td>
                                    <td>{{ optional($payment->paid_date)->format('M d, Y') ?? 'N/A' }}</td>
                                    <td class="no-print" style="text-align: right;">
                                        @if ($payment->payment_type === 'advance' || $payment->payment_type === 'deposit')
                                            <a href="{{ route('admin.payments.edit', $payment) }}"
                                                class="btn-modern btn-edit">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path
                                                        d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z">
                                                    </path>
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.payments.destroy', $payment) }}"
                                                method="POST" style="display: inline-block; margin-left: 0.5rem;"
                                                onsubmit="return confirm('Redeem this advance payment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-modern btn-delete">
                                                    <svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path
                                                            d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                        </path>
                                                    </svg>
                                                    Redeem
                                                </button>
                                            </form>
                                        @else
                                            <span style="color: #94a3b8;">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 3rem; color: #94a3b8;">
                                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2"
                                            style="margin: 0 auto 1rem; color: #cbd5e1;">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="8" x2="12" y2="12">
                                            </line>
                                            <line x1="12" y1="16" x2="12.01" y2="16">
                                            </line>
                                        </svg>
                                        <div>No payments recorded yet.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer-modern no-print">
                    {{ $payments->links() }}
                </div>
            </div>

            <!-- Print Footer (only shows when printing) -->
            <div class="print-footer">
                <p>Generated by Admin Portal on {{ now()->format('F d, Y \a\t h:i A') }}</p>
                <p>Page 1 of 1</p>
            </div>
        </div>
    </div>

    <script>
        function printTable() {
            window.print();
        }

        function exportToPDF() {
            // Create a new window for printing
            const printWindow = window.open('', '_blank');
            const tableContent = document.querySelector('.card-modern').innerHTML;

            // Add print-specific styles and content
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Payments Record - {{ now()->format('Y-m-d') }}</title>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            margin: 20px;
                            color: #000;
                        }
                        .no-print { display: none !important; }
                        table { 
                            width: 100%; 
                            border-collapse: collapse; 
                            margin: 20px 0;
                        }
                        th, td { 
                            border: 1px solid #000; 
                            padding: 8px; 
                            text-align: left;
                        }
                        th { 
                            background-color: #f8f9fa; 
                            font-weight: bold;
                        }
                        .print-header { 
                            text-align: center; 
                            margin-bottom: 30px;
                            border-bottom: 2px solid #000;
                            padding-bottom: 10px;
                        }
                        .print-footer { 
                            text-align: center; 
                            margin-top: 30px;
                            border-top: 1px solid #000;
                            padding-top: 10px;
                            font-size: 12px;
                            color: #666;
                        }
                        .badge-type {
                            padding: 2px 8px;
                            border-radius: 12px;
                            font-size: 11px;
                            border: 1px solid #000;
                        }
                    </style>
                </head>
                <body>
                    <div class="print-header">
                        <h1>Payments Record</h1>
                        <p>Generated on {{ now()->format('F d, Y') }}</p>
                    </div>
                    ${tableContent}
                    <div class="print-footer">
                        <p>Generated by Admin Portal on {{ now()->format('F d, Y \\a\\t h:i A') }}</p>
                        <p>Total Records: {{ $payments->total() }} | Total Amount: ₱{{ number_format($payments->sum('amount'), 2) }}</p>
                    </div>
                </body>
                </html>
            `);

            printWindow.document.close();
            printWindow.print();
        }

        // Add page breaks for long tables (optional enhancement)
        function addPageBreaks() {
            const rows = document.querySelectorAll('.table-modern tbody tr');
            const pageSize = 20; // Number of rows per page

            rows.forEach((row, index) => {
                if (index > 0 && index % pageSize === 0) {
                    row.classList.add('page-break');
                }
            });
        }

        // Call this when the page loads if you want automatic page breaks
        document.addEventListener('DOMContentLoaded', addPageBreaks);
    </script>

</x-appadmin-layout>
