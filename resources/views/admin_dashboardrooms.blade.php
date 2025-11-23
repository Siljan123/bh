<x-appadmin-layout>
    <x-slot name="header">
        @if (session('success'))
            <div id="floating-notification" class="floating-notification">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div id="floating-notification" class="floating-notification error">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="15" y1="9" x2="9" y2="15"></line>
                    <line x1="9" y1="9" x2="15" y2="15"></line>
                </svg>
                <p>{{ session('error') }}</p>
            </div>
        @endif
    </x-slot>

    <style>
        .rooms-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f0fdf4 0%, #dbeafe 100%);
            padding: 2rem 0;
        }

        .floating-notification {
            position: fixed;
            top: 2rem;
            right: 2rem;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease-out, fadeOut 0.3s ease-in 4.7s;
            z-index: 1000;
        }

        .floating-notification.error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3);
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateX(400px);
            }
        }

        .page-header {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .page-title-section {
            flex: 1;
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
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            padding: 0.5rem;
            border-radius: 12px;
            display: inline-flex;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1rem;
        }

        .btn-add-room {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 0.875rem 1.75rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            border: none;
            font-size: 0.9375rem;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-add-room:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
        }

        .card-modern {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            border: 1px solid #e2e8f0;
            overflow: hidden;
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
            text-align: center;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }

        .table-modern td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.875rem;
            color: #334155;
            text-align: center;
            vertical-align: middle;
        }

        .table-modern tbody tr {
            transition: all 0.2s;
        }

        .table-modern tbody tr:hover {
            background: linear-gradient(to right, #f0fdf4 0%, transparent 100%);
        }

        .room-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            margin: 0 auto;
            display: block;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .room-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.9375rem;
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

        .status-available {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border-color: #86efac;
        }

        .status-unavailable {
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

        .dot-available {
            background: #22c55e;
            box-shadow: 0 0 8px rgba(34, 197, 94, 0.6);
        }

        .dot-unavailable {
            background: #ef4444;
            box-shadow: 0 0 8px rgba(239, 68, 68, 0.6);
        }

        .price-tag {
            font-weight: 700;
            color: #059669;
            font-size: 1.125rem;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .guest-name {
            color: #0891b2;
            font-weight: 600;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            background: #ecfeff;
            padding: 0.375rem 0.75rem;
            border-radius: 8px;
            border: 1px solid #a5f3fc;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-action {
            padding: 0.625rem;
            border: 2px solid transparent;
            background: transparent;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-delete {
            color: #ef4444;
            border-color: transparent;
        }

        .btn-delete:not(:disabled):hover {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-color: #fca5a5;
            transform: scale(1.1);
        }

        .btn-delete:disabled {
            color: #cbd5e1;
            cursor: not-allowed;
            opacity: 0.5;
        }

        .btn-delete:disabled:hover {
            transform: none;
            background: transparent;
        }

        .capacity-badge {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e40af;
            padding: 0.5rem 0.875rem;
            border-radius: 8px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 2px solid #93c5fd;
        }

        .bookings-count {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.125rem;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
            min-width: 3rem;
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

        .tooltip {
            position: relative;
            display: inline-block;
        }

        .tooltip .tooltiptext {
            visibility: hidden;
            width: 200px;
            background-color: #1e293b;
            color: #fff;
            text-align: center;
            border-radius: 8px;
            padding: 8px 12px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -100px;
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .tooltip .tooltiptext::after {
            content: "";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: #1e293b transparent transparent transparent;
        }

        .tooltip:hover .tooltiptext {
            visibility: visible;
            opacity: 1;
        }
    </style>

    <div class="rooms-container">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-title-section">
                    <h1 class="page-title">
                        <span class="icon-badge">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" style="color: white;">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                        </span>
                        Rooms Management
                    </h1>
                    <p class="page-subtitle">Manage all your property rooms and availability</p>
                </div>
                <a href="{{ route('admin.rooms.create') }}" class="btn-add-room">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Add New Room
                </a>
            </div>

            <!-- Rooms Table Card -->
            <div class="card-modern">
                <div class="table-container">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Room Details</th>
                                <th>Capacity</th>
                                <th>Price/Month</th>
                                <th>Status</th>
                                <th>Current Guest</th>
                                <th>Bookings</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rooms as $room)
                                @php
                                    $hasGuest = false;
                                    $currentGuest = null;
                                    foreach ($bookings as $booking) {
                                        if ($booking->room_id == $room->id && $booking->status == 'Paid') {
                                            $hasGuest = true;
                                            $currentGuest = App\Models\User::find($booking->user_id);
                                            break;
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <img src="{{ asset('storage/' . $room->image) }}" alt="{{ $room->name }}"
                                            class="room-image"
                                            onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%22 height=%22100%22%3E%3Crect fill=%22%23e2e8f0%22 width=%22100%22 height=%22100%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%2394a3b8%22 font-size=%2212%22%3ENo Image%3C/text%3E%3C/svg%3E'">
                                    </td>
                                    <td>
                                        <div class="room-name">{{ $room->name }}</div>
                                    </td>
                                    <td>
                                        <span class="capacity-badge">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                <circle cx="9" cy="7" r="4"></circle>
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                            </svg>
                                            {{ $room->capacity }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="price-tag">
                                            ₱{{ number_format($room->price, 2) }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($room->status == 1)
                                            <span class="status-badge status-available">
                                                <span class="status-dot dot-available"></span>
                                                Available
                                            </span>
                                        @else
                                            <span class="status-badge status-unavailable">
                                                <span class="status-dot dot-unavailable"></span>
                                                Unavailable
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($hasGuest && $currentGuest)
                                            <div class="guest-name">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="12" cy="7" r="4"></circle>
                                                </svg>
                                                {{ $currentGuest->name }}
                                            </div>
                                        @else
                                            <span style="color: #94a3b8; font-weight: 500;">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="bookings-count">{{ $room->bookings }}</span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <!-- Delete Button with Tooltip -->
                                            <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this room?');"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <div class="tooltip">
                                                    <button type="submit" class="btn-action btn-delete"
                                                        title="Delete Room" {{ $hasGuest ? 'disabled' : '' }}>
                                                        <svg width="20" height="20" viewBox="0 0 24 24"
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
                                                    </button>
                                                    @if ($hasGuest)
                                                        <span class="tooltiptext">Cannot delete: Room has active
                                                            guest</span>
                                                    @endif
                                                </div>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <svg width="64" height="64" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2">
                                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                            </svg>
                                            <div style="font-size: 1.125rem; margin-bottom: 0.5rem; font-weight: 600;">
                                                No rooms available</div>
                                            <div style="font-size: 0.875rem;">Start by adding your first room to the
                                                system.</div>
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

    <script>
        // Auto-hide notification after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const notification = document.getElementById('floating-notification');
            if (notification) {
                setTimeout(() => {
                    notification.style.animation = 'fadeOut 0.3s ease-in forwards';
                    setTimeout(() => notification.remove(), 300);
                }, 5000);
            }
        });
    </script>

</x-appadmin-layout>
