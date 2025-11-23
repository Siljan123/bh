<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\MonthlyPayment;
use Illuminate\Http\Request;

class MonthlyPaymentController extends Controller
{
    //
    public function index()
    {
        $payments = auth()->user()
            ->monthlyPayments()
            ->with('booking.room')
            ->orderBy('payment_year', 'desc')
            ->orderBy('payment_month', 'desc')
            ->paginate(10);

        return view('client.payments.index', compact('payments'));
    }

    // View single payment
    public function show(MonthlyPayment $payment)
    {
        // Ensure user can only view their own payments
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        $payment->load('booking.room');

        return view('client.payments.show', compact('payment'));
    }

    // Submit payment proof (disabled – admin handles payments)
    public function submitPayment(Request $request, MonthlyPayment $payment)
    {
        abort(403, 'Payments are recorded directly by the administrator.');
    }

    // Payment history/transactions
    public function history()
    {
        $paidPayments = auth()->user()
            ->monthlyPayments()
            ->paid()
            ->with('booking.room')
            ->orderBy('paid_date', 'desc')
            ->get();

        $pendingPayments = auth()->user()
            ->monthlyPayments()
            ->pending()
            ->with('booking.room')
            ->orderBy('due_date', 'asc')
            ->get();

        $overduePayments = auth()->user()
            ->monthlyPayments()
            ->overdue()
            ->with('booking.room')
            ->orderBy('due_date', 'asc')
            ->get();

        $advancePayments = auth()->user()
            ->monthlyPayments()
            ->where('payment_type', 'advance')
            ->with('booking.room')
            ->orderBy('payment_year', 'desc')
            ->orderBy('payment_month', 'desc')
            ->get();

        return view('client.payments.history', compact('paidPayments', 'pendingPayments', 'overduePayments', 'advancePayments'));
    }
}
