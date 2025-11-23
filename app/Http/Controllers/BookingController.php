<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $rooms = Room::all();

        return view('client.userbookingdashboard', compact('rooms'));
    }

    public function adminIndex()
    {
        $rooms = Room::all();
        $bookings = Booking::with('user')->get();

        return view('admin_dashboardrooms', [
            'rooms' => $rooms,
            'users' => User::all(),
            'bookings' => $bookings,
            'paidCount' => Booking::where('status', 'Full Payment')->count(),
        ]);
    }

    /**
     * Store a new booking.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // --- count only PAID bookings for availability ---
        $paidCount = Booking::where('room_id', $room->id)
            ->where('status', 'Paid')
            ->count();

        // If all capacity already PAID, no more bookings
        if ($paidCount >= $room->capacity) {
            return back()->withErrors([
                'message' => 'This room is already full (all slots are paid).',
            ]);
        }

        // ✅ allow booking even if there are "Pending" ones
        Booking::create([
            'room_id' => $room->id,
            'user_id' => Auth::id(),
            'status' => 'Pending',
            'total_amount' => 0,
            'paid_amount' => 0,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Room booked successfully (pending payment).');
    }

    /**
     * Cancel a booking.
     */
    public function cancel(Booking $id)
    {
        $id->delete();

        return redirect()->route('admin.customers')
            ->with('success', 'Booking deleted successfully by admin.');
    }

    /**
     * Update booking status (admin or authorized user).
     *
     * This is where we handle:
     *  - Status change (Pending → Paid)
     *  - First-come-first-serve logic:
     *      when a booking becomes Paid and fills the capacity,
     *      all other Pending bookings for that room are cancelled.
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:Pending,Paid',
        ]);

        $room = $booking->room;

        if (! $room) {
            return back()->with('error', 'Room not found for this booking.');
        }

        /*
        |--------------------------------------------------------------------------
        | 🔵 WHEN MARKING AS PAID
        |--------------------------------------------------------------------------
        */
        if ($request->status === 'Paid') {

            // Update main booking
            $booking->update([
                'status' => 'Paid',
                'total_amount' => $room->price,
                'paid_amount' => $room->price,
            ]);

            // Count how many Paid bookings exist
            $paidCount = Booking::where('room_id', $room->id)
                ->where('status', 'Paid')
                ->count();

            // If full → cancel other pending bookings
            if ($paidCount >= $room->capacity) {

                Booking::where('room_id', $room->id)
                    ->where('status', 'Pending')
                    ->where('id', '!=', $booking->id)
                    ->update([
                        'status' => 'Cancelled',
                    ]);

                $room->update(['status' => false]); // room full

            } else {
                $room->update(['status' => true]);
            }

            return back()->with('success', 'Booking marked as Paid.');
        }

        /*
        |--------------------------------------------------------------------------
        | 🔵 WHEN MARKING AS PENDING AGAIN
        |--------------------------------------------------------------------------
        */
        if ($request->status === 'Pending') {

            // Make this booking Pending again
            $booking->update([
                'status' => 'Pending',
                'total_amount' => 0,
                'paid_amount' => 0,
            ]);

            // Recalculate how many are Paid now
            $paidCount = Booking::where('room_id', $room->id)
                ->where('status', 'Paid')
                ->count();

            // If room is no longer full → set to available
            $room->status = $paidCount < $room->capacity;
            $room->save();

            /*
            |--------------------------------------------------------------------------
            | 🔥 EXTRA FEATURE: RESTORE CANCELLED BOOKINGS
            | When room becomes available again, bring back cancelled ones (FIFO)
            |--------------------------------------------------------------------------
            */

            if ($paidCount < $room->capacity) {

                $slotsLeft = $room->capacity - $paidCount;

                // Restore oldest cancelled bookings (first come first serve)
                Booking::where('room_id', $room->id)
                    ->where('status', 'Cancelled')
                    ->orderBy('id', 'asc')
                    ->limit($slotsLeft)
                    ->update([
                        'status' => 'Pending',
                    ]);
            }

            return back()->with('success', 'Booking status updated successfully.');
        }
    }
}
