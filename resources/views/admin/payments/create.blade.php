<x-appadmin-layout>

    @section('title', 'Create Monthly Payment')

    <style>
        .payment-create-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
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
            border-radius: 8px;
            display: inline-flex;
        }

        .page-subtitle {
            color: #64748b;
            font-size: 1rem;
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

        .card-body-modern {
            padding: 2rem;
        }

        .form-label-modern {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.5rem;
        }

        .form-control-modern {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.2s;
            background: white;
        }

        .form-control-modern:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-control-modern:read-only {
            background: #f8fafc;
            color: #64748b;
        }

        .text-required {
            color: #ef4444;
        }

        .alert-info-modern {
            padding: 1rem 1.25rem;
            border-radius: 10px;
            background: #dbeafe;
            border: 1px solid #93c5fd;
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .alert-info-modern p {
            margin: 0;
            color: #1e40af;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .alert-info-modern strong {
            color: #1e3a8a;
            font-weight: 600;
        }

        .form-help-text {
            font-size: 0.8125rem;
            color: #64748b;
            margin-top: 0.375rem;
            display: block;
        }

        .btn-modern {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9375rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-primary-modern {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-primary-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
        }

        .btn-secondary-modern {
            background: #f1f5f9;
            color: #475569;
        }

        .btn-secondary-modern:hover {
            background: #e2e8f0;
        }

        .form-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }

        .info-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .info-card-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
        }

        .info-card-row:not(:last-child) {
            border-bottom: 1px solid #e2e8f0;
        }

        .info-label {
            font-size: 0.8125rem;
            color: #64748b;
            font-weight: 500;
        }

        .info-value {
            font-size: 0.9375rem;
            color: #1e293b;
            font-weight: 600;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
            margin: 2rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e2e8f0;
        }
    </style>

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Duplicate Payment',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#ef4444',
                    customClass: {
                        popup: 'rounded-xl',
                        confirmButton: 'rounded-lg'
                    }
                });
            });
        </script>
    @endif

    <div class="payment-create-container">
        <div class="max-w-5xl mx-auto px-4 mt-20">
            <!-- Page Header -->

            <div class="page-header mt-4">

                <p class="page-subtitle">Record a new payment for this booking</p>

            </div>
            <!-- Payment Form Card -->
            <div class="card-modern">

                <div class="card-header-gradient">
                    <h2>Payment Details</h2>
                </div>
                <div class="card-body-modern">
                    <!-- Booking Information -->
                    <div class="info-card">
                        <div class="info-card-row">
                            <span class="info-label">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    style="display: inline; vertical-align: middle; margin-right: 0.25rem;">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                Tenant
                            </span>
                            <span class="info-value">{{ $booking->user->name }}</span>
                        </div>
                        <div class="info-card-row">
                            <span class="info-label">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    style="display: inline; vertical-align: middle; margin-right: 0.25rem;">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                    <polyline points="9 22 9 12 15 12 15 22"></polyline>
                                </svg>
                                Room
                            </span>
                            <span class="info-value">{{ $booking->room->name }}</span>
                        </div>
                    </div>

                    <form action="{{ route('admin.payments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">

                        <!-- Basic Payment Information -->
                        <h3 class="section-title">Payment Information</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label-modern">
                                        Year <span class="text-required">*</span>
                                    </label>
                                    <input type="number" name="payment_year" class="form-control-modern"
                                        value="{{ old('payment_year', date('Y')) }}" min="2024" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label-modern">
                                        Month <span class="text-required">*</span>
                                    </label>
                                    <select name="payment_month" class="form-control-modern" required>
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}"
                                                {{ (int) old('payment_month', date('n')) === $i ? 'selected' : '' }}>
                                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label-modern">
                                        Amount <span class="text-required">*</span>
                                    </label>
                                    <input type="number" name="amount" class="form-control-modern"
                                        value="{{ old('amount', $booking->room->price) }}" step="0.01" min="0"
                                        required>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Type and Details -->
                        <h3 class="section-title">Payment Type</h3>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label-modern">
                                        Payment Type <span class="text-required">*</span>
                                    </label>
                                    <select name="payment_type" class="form-control-modern" required>
                                        @php($selectedType = old('payment_type', 'rent'))
                                        <option value="rent" {{ $selectedType === 'rent' ? 'selected' : '' }}>
                                            Monthly Rent
                                        </option>
                                        <option value="deposit" {{ $selectedType === 'deposit' ? 'selected' : '' }}>
                                            Security Deposit
                                        </option>
                                        <option value="advance" {{ $selectedType === 'advance' ? 'selected' : '' }}>
                                            Advance Payment
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label-modern">
                                        Months Covered
                                    </label>
                                    <input type="number" name="months_covered" class="form-control-modern"
                                        value="{{ old('months_covered', 1) }}" min="1" max="12">
                                    <small class="form-help-text">Use for advance payments (e.g. 3 months).</small>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced Options -->
                        <h3 class="section-title">Advanced Options</h3>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label-modern">
                                        Advance Months (optional)
                                    </label>
                                    <input type="number" name="advance_months" class="form-control-modern"
                                        value="{{ old('advance_months', 0) }}" min="0" max="12">
                                    <small class="form-help-text">Automatically adds fully paid entries for the next
                                        months.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label-modern">
                                        Notes
                                    </label>
                                    <textarea name="notes" class="form-control-modern" rows="3" placeholder="Optional remarks or comments">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn-modern btn-primary-modern">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                Create Payment
                            </button>
                            <a href="{{ route('admin.payments.index') }}" class="btn-modern btn-secondary-modern">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <line x1="19" y1="12" x2="5" y2="12"></line>
                                    <polyline points="12 19 5 12 12 5"></polyline>
                                </svg>
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-appadmin-layout>
