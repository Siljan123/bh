<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // Total tenants
        $totalTenants = User::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $monthlyIncome = Booking::whereIn('status', ['Pending', 'Paid'])
            ->whereMonth('updated_at', Carbon::now()->month)
            ->sum('paid_amount');

        // Monthly expenses (you can later replace this with actual data from expenses table)
        $monthlyExpenses = 5000;

        // ROI calculation
        $roi = $monthlyExpenses > 0
            ? round((($monthlyIncome - $monthlyExpenses) / $monthlyExpenses) * 100, 2)
            : 0;

        // Unpaid balances (total amount not yet paid for reservations)
        $unpaidReservations = Booking::with(['user', 'room'])
            ->where('status', 'Pending')
            ->get();
        // Calculate total based on room price
        $totalAmount = $unpaidReservations->sum(function ($booking) {
            return $booking->room->price;
        });

        // Room occupancy rate
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', false)->count(); // Assuming false = occupied
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 2) : 0;

        // Boarders list
        $boarders = Booking::with(['user', 'room'])
            ->whereIn('status', ['Pending', 'Paid'])
            ->orderBy('paid_amount', 'asc')
            ->get();

        // Chart data
        $chartData = [
            'labels' => ['Monthly Income', 'Monthly Expenses'], //'labels' => ['January', 'February', 'March'],
            'data' => [$monthlyIncome, $monthlyExpenses], //'data' => [10, 20, 30]
        ];

        return view('admin_reports', compact(
            'totalTenants',
            'monthlyIncome',
            'monthlyExpenses',
            'roi',
            'unpaidReservations',
            'occupancyRate',
            'boarders',
            'chartData',
            'totalAmount',
            'pendingBookings'
        ));
    }
}
