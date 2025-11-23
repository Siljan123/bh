<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MonthlyPayment;
use Illuminate\Support\Carbon;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = MonthlyPayment::with(['user', 'booking.room'])
            ->where('status', 'Paid')
            ->orderByDesc('paid_date')
            ->get();

        $monthlyHistory = $payments->groupBy(function (MonthlyPayment $payment) {
            $date = $payment->paid_date ?? $payment->updated_at;

            return Carbon::parse($date)->format('F Y');
        });

        return view('admin.payments.histories', compact('monthlyHistory'));
    }
}
