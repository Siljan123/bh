<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\MonthlyPayment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class MonthlyPaymentController extends Controller
{
    //
    public function index(Request $request)
    {
        $query = MonthlyPayment::with(['user', 'booking.room']);

        // Filter by month/year
        if ($request->has('month') && $request->month) {
            $query->where('payment_month', $request->month);
        }
        if ($request->has('year') && $request->year) {
            $query->where('payment_year', $request->year);
        }

        $payments = $query->orderBy('payment_year', 'desc')
            ->orderBy('payment_month', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    // Create monthly payment for a booking
    public function create(Booking $booking)
    {
        return view('admin.payments.create', compact('booking'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'payment_year' => 'required|integer|min:2024',
            'payment_month' => 'required|integer|min:1|max:12',
            'amount' => 'required|numeric|min:0',
            'payment_type' => 'required|in:rent,deposit,advance',
            'months_covered' => 'nullable|integer|min:1|max:12',
            'advance_months' => 'nullable|integer|min:0|max:12',
            'notes' => 'nullable|string|max:1000',
        ]);

        $booking = Booking::with(['user', 'room'])->findOrFail($validated['booking_id']);

        $monthsCovered = max(1, (int) ($validated['months_covered'] ?? 1));
        $advanceMonths = (int) ($validated['advance_months'] ?? 0);

        $duplicateMonths = [];
        $targetDate = Carbon::create($validated['payment_year'], $validated['payment_month'], 1);

        // Check if payment already exists for the main month
        $exists = MonthlyPayment::where('booking_id', $booking->id)
            ->where('payment_year', $targetDate->year)
            ->where('payment_month', $targetDate->month)
            ->exists();

        if ($exists) {
            $duplicateMonths[] = $targetDate->format('F Y');
        }

        // Check for duplicates in advance months
        if ($advanceMonths > 0) {
            for ($i = 1; $i <= $advanceMonths; $i++) {
                $futureDate = $targetDate->copy()->addMonths($i);
                $existsFuture = MonthlyPayment::where('booking_id', $booking->id)
                    ->where('payment_year', $futureDate->year)
                    ->where('payment_month', $futureDate->month)
                    ->exists();

                if ($existsFuture) {
                    $duplicateMonths[] = $futureDate->format('F Y');
                }
            }
        }

        if (count($duplicateMonths) > 0) {
            return back()
                ->with('error', 'Payments already exist for: '.implode(', ', $duplicateMonths))
                ->withInput();
        }

        $paymentsCreated = [];
        $totalApplied = 0;
        $paidDate = now();
        $notes = $request->notes;

        DB::transaction(function () use (&$paymentsCreated, &$totalApplied, $booking, $validated, $monthsCovered, $advanceMonths, $paidDate, $notes) {
            // Create main payment record
            $payment = MonthlyPayment::create([
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'payment_year' => $validated['payment_year'],
                'payment_month' => $validated['payment_month'],
                'amount' => $validated['amount'],
                'status' => 'Paid',
                'paid_date' => $paidDate,
                'payment_type' => $validated['payment_type'],
                'months_covered' => $monthsCovered,
                'notes' => $notes,
            ]);

            $paymentsCreated[] = $payment;
            $totalApplied += $validated['amount'];

            // Create advance payment records if specified
            if ($advanceMonths > 0) {
                $baseDate = Carbon::create($validated['payment_year'], $validated['payment_month'], 1);

                for ($i = 1; $i <= $advanceMonths; $i++) {
                    $targetDate = $baseDate->copy()->addMonths($i);

                    // Double-check to avoid duplicates
                    $alreadyExists = MonthlyPayment::where('booking_id', $booking->id)
                        ->where('payment_year', $targetDate->year)
                        ->where('payment_month', $targetDate->month)
                        ->exists();

                    if ($alreadyExists) {
                        continue;
                    }

                    $advancePayment = MonthlyPayment::create([
                        'booking_id' => $booking->id,
                        'user_id' => $booking->user_id,
                        'payment_year' => $targetDate->year,
                        'payment_month' => $targetDate->month,
                        'amount' => $booking->room->price,
                        'status' => 'Paid',
                        'paid_date' => $paidDate,
                        'payment_type' => 'advance',
                        'months_covered' => 1,
                        'notes' => 'Auto-generated advance payment',
                    ]);

                    $paymentsCreated[] = $advancePayment;
                    $totalApplied += $booking->room->price;
                }
            }

            // Update booking amounts
            $booking->paid_amount = ($booking->paid_amount ?? 0) + $totalApplied;

            if (($booking->total_amount ?? 0) <= 0) {
                $booking->total_amount = max($booking->paid_amount, $booking->room->price ?? $booking->paid_amount);
            }

            // if ($booking->paid_amount > 0) {
            //     $booking->status = 'Paid';
            // }

            $booking->save();
        });

        // Send notifications for each payment created
        foreach ($paymentsCreated as $createdPayment) {
            NotificationService::paymentSuccess($createdPayment);
        }

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Payment recorded successfully. Total: ₱'.number_format($totalApplied, 2));
    }

    // Generate monthly payments for all active bookings
    public function generateMonthly(Request $request)
    {
        $request->validate([
            'payment_year' => 'required|integer|min:2024',
            'payment_month' => 'required|integer|min:1|max:12',
        ]);

        $activeBookings = Booking::where('status', 'Paid')
            ->with('room')
            ->get();

        $generated = 0;
        $skipped = 0;

        foreach ($activeBookings as $booking) {
            // Check if payment already exists for this month/year
            $exists = MonthlyPayment::where('booking_id', $booking->id)
                ->where('payment_year', $request->payment_year)
                ->where('payment_month', $request->payment_month)
                ->exists();

            if ($exists) {
                $skipped++;

                continue;
            }

            DB::transaction(function () use ($booking, $request) {
                $payment = MonthlyPayment::create([
                    'booking_id' => $booking->id,
                    'user_id' => $booking->user_id,
                    'payment_year' => $request->payment_year,
                    'payment_month' => $request->payment_month,
                    'amount' => $booking->room->price,
                    'status' => 'Paid',
                    'paid_date' => now(),
                    'payment_type' => 'rent',
                    'months_covered' => 1,
                ]);

                // Update booking amounts
                $booking->paid_amount = ($booking->paid_amount ?? 0) + $booking->room->price;

                if (($booking->total_amount ?? 0) <= 0) {
                    $booking->total_amount = max($booking->room->price, $booking->paid_amount);
                }

                // if ($booking->paid_amount > 0) {
                //     $booking->status = 'Paid';
                // }

                $booking->save();

                // Send notification
                NotificationService::paymentSuccess($payment);
            });

            $generated++;
        }

        $message = "Generated {$generated} monthly payments.";
        if ($skipped > 0) {
            $message .= " Skipped {$skipped} existing payments.";
        }

        return redirect()
            ->route('admin.payments.index')
            ->with('success', $message);
    }

    public function edit(MonthlyPayment $payment)
    {
        if (! in_array($payment->payment_type, ['advance', 'deposit'])) {
            return redirect()
                ->route('admin.payments.index')
                ->with('error', 'Only advance payments can be edited.');
        }

        $payment->load('booking.room', 'user');

        return view('admin.payments.edit', compact('payment'));
    }

    public function update(Request $request, MonthlyPayment $payment)
    {
        if (! in_array($payment->payment_type, ['advance', 'deposit'])) {
            return redirect()
                ->route('admin.payments.index')
                ->with('error', 'Only advance payments can be updated.');
        }

        $validated = $request->validate([
            'payment_month' => 'required|integer|min:1|max:12',
            'payment_year' => 'required|integer|min:2000|max:2100',
            'amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Check for duplicate month/year for same user and booking
        $exists = MonthlyPayment::where('user_id', $payment->user_id)
            ->where('booking_id', $payment->booking_id)
            ->where('payment_month', $validated['payment_month'])
            ->where('payment_year', $validated['payment_year'])
            ->where('id', '!=', $payment->id) // exclude current payment
            ->exists();

        if ($exists) {
            return redirect()
                ->back()
                ->with('duplicate', 'A payment for this month and year already exists.');
        }

        $booking = $payment->booking()->lockForUpdate()->first();
        $originalAmount = $payment->amount;

        DB::transaction(function () use ($payment, $validated, $booking, $originalAmount) {

            $payment->update([
                'payment_month' => $validated['payment_month'],
                'payment_year' => $validated['payment_year'],
                'amount' => $validated['amount'],
                'notes' => $validated['notes'],
            ]);

            $difference = $validated['amount'] - $originalAmount;

            if ($difference !== 0) {
                $booking->paid_amount = max(0, ($booking->paid_amount ?? 0) + $difference);
                // $booking->status = $booking->paid_amount > 0 ? 'Paid' : 'Pending';
                $booking->save();
            }
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Advance payment updated successfully.');
    }

    public function destroy(MonthlyPayment $payment)
    {
        if (! in_array($payment->payment_type, ['advance', 'deposit'])) {
            return redirect()
                ->route('admin.payments.index')
                ->with('error', 'Only advance payments can be deleted.');
        }

        $booking = $payment->booking()->lockForUpdate()->first();

        DB::transaction(function () use ($payment, $booking) {
            // Subtract the payment amount from booking's paid amount
            $booking->paid_amount = max(0, ($booking->paid_amount ?? 0) - $payment->amount);

            // Update booking status
            $booking->status = $booking->paid_amount > 0 ? 'Paid' : 'Pending';
            $booking->save();

            // Delete the payment record
            $payment->delete();
        });

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Advance payment deleted successfully.');
    }
}
