<x-appadmin-layout>
    <x-slot name="header">
    </x-slot>

    <style>
        .bookings-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f0fdf4 0%, #dbeafe 100%);
            padding: 2rem 0;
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
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            padding: 0.5rem;
            border-radius: 12px;
            display: inline-flex;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1rem;
        }

        .card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .card-header-modern {
            padding: 1.5rem;
            border-bottom: 2px solid #e2e8f0;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        }

        .card-header-modern h2 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
        }

        .table-container {
            overflow-x: auto;
        }

        .table-modern {
            width: 100%;
            border-collapse: collapse;
        }

        .table-modern thead {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #e2e8f0;
        }

        .table-modern th {
            padding: 1rem;
            text-align: left;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table-modern th.text-center {
            text-align: center;
        }

        .table-modern td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.875rem;
            color: #334155;
            vertical-align: middle;
        }

        .table-modern tbody tr {
            transition: all 0.2s;
        }

        .table-modern tbody tr:hover {
            background: linear-gradient(to right, #f0fdf4 0%, transparent 100%);
        }

        .table-modern tbody tr.cancelled-row {
            opacity: 0.6;
            background: linear-gradient(to right, #fee2e2 0%, transparent 100%);
        }

        .table-modern tbody tr.cancelled-row:hover {
            background: linear-gradient(to right, #fecaca 0%, transparent 100%);
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.875rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: #1e293b;
        }

        .user-email {
            font-size: 0.75rem;
            color: #64748b;
        }

        .room-cell {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .room-icon {
            padding: 0.5rem;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .room-name {
            font-weight: 600;
            color: #334155;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.8125rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 2px solid;
        }

        .status-pending {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border-color: #fbbf24;
        }

        .status-paid {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border-color: #86efac;
        }

        .status-cancelled {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border-color: #fca5a5;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        .dot-pending {
            background: #f59e0b;
            box-shadow: 0 0 8px rgba(245, 158, 11, 0.6);
        }

        .dot-paid {
            background: #22c55e;
            box-shadow: 0 0 8px rgba(34, 197, 94, 0.6);
        }

        .dot-cancelled {
            background: #ef4444;
            box-shadow: 0 0 8px rgba(239, 68, 68, 0.6);
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            justify-content: center;
        }

        .select-modern {
            padding: 0.625rem 0.875rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.875rem;
            color: #334155;
            background: white;
            transition: all 0.2s;
            min-width: 130px;
            font-weight: 600;
        }

        .select-modern:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .select-modern:disabled {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .btn-save {
            padding: 0.625rem 1.125rem;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.8125rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        }

        .btn-save:disabled {
            background: linear-gradient(135deg, #cbd5e1 0%, #94a3b8 100%);
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-save:disabled:hover {
            transform: none;
        }

        .btn-payment {
            padding: 0.625rem 1.125rem;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.8125rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .btn-payment:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(59, 130, 246, 0.4);
        }

        .btn-delete {
            padding: 0.625rem 1.125rem;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.8125rem;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
        }

        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #94a3b8;
        }

        .empty-state svg {
            margin: 0 auto 1rem;
            color: #cbd5e1;
        }

        .cancelled-label {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.25rem 0.625rem;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-left: 0.5rem;
        }
    </style>

    {{-- Success alert --}}
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'rounded-xl',
                        confirmButton: 'rounded-lg'
                    }
                });
            });
        </script>
    @endif

    <div class="bookings-container">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">
                    <span class="icon-badge">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" style="color: white;">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                        </svg>
                    </span>
                    Bookings Management
                </h1>
                <p class="page-subtitle">Manage booking status, payment records, and cancelled bookings</p>
            </div>

            <!-- Bookings Table Card -->
            <div class="card-modern">
                <div class="card-header-modern">
                    <h2>All Bookings</h2>
                </div>
                <div class="table-container">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Tenant</th>
                                <th>Room</th>
                                <th class="text-center">Current Status</th>
                                <th class="text-center">Update Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $booking)
                                <tr class="{{ $booking->status == 'Cancelled' ? 'cancelled-row' : '' }}">
                                    <!-- User Column -->
                                    <td>
                                        <div class="user-cell">
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($booking->user->name, 0, 1)) }}
                                            </div>
                                            <div class="user-info">
                                                <div class="user-name">
                                                    {{ $booking->user->name }}
                                                    @if ($booking->status == 'Cancelled')
                                                        <span class="cancelled-label">
                                                            <svg width="12" height="12" viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor" stroke-width="2">
                                                                <circle cx="12" cy="12" r="10"></circle>
                                                                <line x1="15" y1="9" x2="9"
                                                                    y2="15"></line>
                                                                <line x1="9" y1="9" x2="15"
                                                                    y2="15"></line>
                                                            </svg>
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="user-email">{{ $booking->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Room Column -->
                                    <td>
                                        <div class="room-cell">
                                            <div class="room-icon">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" style="color: white;">
                                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                                </svg>
                                            </div>
                                            <span class="room-name">{{ $booking->room->name }}</span>
                                        </div>
                                    </td>

                                    <!-- Status Column -->
                                    <td class="text-center">
                                        @if ($booking->status == 'Pending')
                                            <span class="status-badge status-pending">
                                                <span class="status-dot dot-pending"></span>
                                                Pending
                                            </span>
                                        @elseif ($booking->status == 'Paid')
                                            <span class="status-badge status-paid">
                                                <span class="status-dot dot-paid"></span>
                                                Paid
                                            </span>
                                        @else
                                            <span class="status-badge status-cancelled">
                                                <span class="status-dot dot-cancelled"></span>
                                                Cancelled
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Change Status Column -->
                                    <td class="text-center">
                                        <form action="{{ route('admin.bookings.updateStatus', $booking) }}"
                                            method="POST" class="status-form">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="select-modern"
                                                {{ $booking->status == 'Cancelled' ? 'disabled' : '' }}>
                                                <option value="Pending"
                                                    {{ $booking->status == 'Pending' ? 'selected' : '' }}>
                                                    Pending
                                                </option>
                                                <option value="Paid"
                                                    {{ $booking->status == 'Paid' ? 'selected' : '' }}>
                                                    Paid
                                                </option>
                                            </select>
                                            <button type="submit" class="btn-save"
                                                {{ $booking->status == 'Cancelled' ? 'disabled' : '' }}>
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path
                                                        d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z">
                                                    </path>
                                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                                    <polyline points="7 3 7 8 15 8"></polyline>
                                                </svg>
                                                Save
                                            </button>
                                        </form>
                                    </td>

                                    <!-- Actions Column -->
                                    <td class="text-center">
                                        <div class="action-buttons">
                                            @if ($booking->status == 'Cancelled')
                                                <!-- Delete Button for Cancelled Bookings -->
                                                <form
                                                    action="{{ route('admin.bookings.admin.destroy', $booking->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to permanently delete this cancelled booking?');"
                                                    style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-delete">
                                                        <svg width="16" height="16" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2">
                                                            <polyline points="3 6 5 6 21 6"></polyline>
                                                            <path
                                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                            </path>
                                                            <line x1="10" y1="11" x2="10"
                                                                y2="17"></line>
                                                            <line x1="14" y1="11" x2="14"
                                                                y2="17"></line>
                                                        </svg>
                                                        Delete
                                                    </button>
                                                </form>
                                            @else
                                                <!-- Add Payment Button for Active Bookings -->
                                                <a href="{{ route('admin.payments.create', $booking) }}"
                                                    class="btn-payment">
                                                    <svg width="16" height="16" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2">
                                                        <rect x="1" y="4" width="22" height="16"
                                                            rx="2" ry="2"></rect>
                                                        <line x1="1" y1="10" x2="23"
                                                            y2="10"></line>
                                                    </svg>
                                                    Record Payment
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path
                                                    d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2">
                                                </path>
                                                <rect x="8" y="2" width="8" height="4" rx="1"
                                                    ry="1"></rect>
                                            </svg>
                                            <div style="font-size: 1.125rem; margin-bottom: 0.5rem; font-weight: 600;">
                                                No bookings found</div>
                                            <div style="font-size: 0.875rem;">There are currently no bookings to
                                                display.</div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</x-appadmin-layout>
