<?php

use App\Http\Controllers\Admin\MonthlyPaymentController as AdminMonthlyPaymentController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Client\MonthlyPaymentController as ClientMonthlyPaymentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Models\Booking;
use App\Models\Message;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Client & Admin Auth Required Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/Rooms', function () {
        $user = Auth::user();

        // Redirect based on role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $rooms = Room::all();

        return view('client.dashboard', compact('rooms'));
    })->name('dashboard');

    // User Booking Details
    Route::get('/users/booking/details/dashboard', function () {
        $userId = Auth::id();

        return view('client.usersbookingdetails', [
            'rooms' => Room::all(),
            'user' => User::findOrFail($userId),
            'bookings' => Booking::where('user_id', $userId)->get(),
        ]);
    })->name('bookings.details');

    // My Bookings Page
    Route::get('/mybookings/dashboard', function () {
        return view('client.userbookingdashboard', ['rooms' => Room::all()]);
    })->name('book.dashboard');

    // Client Bookings & Payments
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{id}', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Client Monthly Payments
    Route::prefix('monthly-payments')->name('client.payments.')->group(function () {
        Route::get('/', [ClientMonthlyPaymentController::class, 'index'])->name('index');
        Route::get('/history', [ClientMonthlyPaymentController::class, 'history'])->name('history');
        Route::get('/{payment}', [ClientMonthlyPaymentController::class, 'show'])->name('show');
        Route::post('/{payment}/submit', [ClientMonthlyPaymentController::class, 'submitPayment'])->name('submit');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [AdminProfileController::class, 'destroy'])->name('profile.destroy');
});
/*
|--------------------------------------------------------------------------
| Admin Routes (Role-based check)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Admin Login (guest only)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminController::class, 'view'])->name('login');
        Route::post('/login', [AdminController::class, 'store'])->name('login.store');
    });

    // Admin Protected Routes
    Route::middleware(['auth', 'admin'])->group(function () {
        // Monthly Payments Routes
        Route::prefix('payments')->name('payments.')->group(function () {
            Route::get('/', [AdminMonthlyPaymentController::class, 'index'])->name('index');
            Route::get('/generate', [AdminMonthlyPaymentController::class, 'generateMonthly'])->name('generate');
            Route::post('/generate', [AdminMonthlyPaymentController::class, 'generateMonthly'])->name('generate.store');
            Route::get('/create/{booking}', [AdminMonthlyPaymentController::class, 'create'])->name('create');
            Route::post('/', [AdminMonthlyPaymentController::class, 'store'])->name('store');
            Route::get('/{payment}/edit', [AdminMonthlyPaymentController::class, 'edit'])->name('edit');
            Route::put('/{payment}', [AdminMonthlyPaymentController::class, 'update'])->name('update');
            Route::delete('/{payment}', [AdminMonthlyPaymentController::class, 'destroy'])->name('destroy');
        });

        Route::resource('rooms', RoomController::class)->except(['show', 'index']);
        Route::get('/customer', function () {
            $rooms = Room::all();
            $users = User::all();
            $bookings = Booking::all();

            return view('admin_costumer_dashboard', compact('rooms', 'users', 'bookings'));
        })->name('customer');

        Route::get('/dashboard', function () {
            $user = Auth::user();
            if ($user->role !== 'admin') {
                abort(403, 'Unauthorized access.');
            }

            return view('admin_dashboardrooms', [
                'rooms' => Room::all(),
                'users' => User::all(),
                'bookings' => Booking::all(),
                'paidCount' => Booking::where('status', 'Full Payment')->count(),
            ]);
        })->name('dashboard');

        // Reports
        Route::get('/report', [ReportController::class, 'index'])->name('report');

        // Admin Bookings
        Route::get('/bookings', [BookingController::class, 'adminIndex'])->name('bookings');
        Route::put('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');
        Route::delete('/bookings/{id}', [BookingController::class, 'cancel'])->name('bookings.admin.destroy');
        // Payments Admin
        Route::get('/payments/histories', [AdminPaymentController::class, 'index'])->name('payments.histories');

        // Customers
        Route::get('/customers', function () {
            return view('admin_costumer_dashboard', [
                'rooms' => Room::all(),
                'users' => User::all(),
                'bookings' => Booking::all(),
            ]);
        })->name('customers');

        // Admin Logout

    });
});
Route::post('/Admin/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/admin/login');
})->name('admin.logout');

Route::middleware(['auth'])->prefix('user')->group(function () {
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('/messages', [MessageController::class, 'index'])->name('user.messages.index');
    Route::get('/messages/get', [MessageController::class, 'getMessages'])->name('user.messages.get');
    Route::post('/messages/send', [MessageController::class, 'sendMessage'])->name('user.messages.send');
    Route::get('/messages/check/{lastMessageId?}', [MessageController::class, 'checkNewMessages'])->name('user.messages.check');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('admin.messages.index');
    Route::delete('/messages/conversation/{user}', [AdminController::class, 'deleteConversation'])->name('admin.messages.conversation.delete');
    Route::post('/messages/mark-read', [AdminController::class, 'markMessagesAsRead'])->name('admin.messages.mark-read');
    // Delete individual message
    Route::delete('/messages/{message}', [AdminController::class, 'deleteMessage'])->name('admin.messages.delete');
    Route::get('/messages/{user}', [MessageController::class, 'show'])->name('admin.messages.show');
    Route::get('/messages/get/{user}', [MessageController::class, 'getMessages'])->name('admin.messages.get');
    Route::post('/messages/send', [MessageController::class, 'sendMessage'])->name('admin.messages.send');
    Route::get('/messages/check-new/{user}/{lastMessageId}', [AdminController::class, 'checkNewMessages'])->name('admin.messages.check-new');
    Route::get('/messages/check/{userId}/{lastMessageId?}', [MessageController::class, 'checkAdminConversation'])->name('admin.messages.check');

});

Route::get('/messages/conversation-counts', [MessageController::class, 'conversationCounts'])
    ->name('admin.messages.conversation-counts');
Route::middleware(['auth'])->group(function () {
    // Edit message
    Route::get('/messages/{message}/edit', [MessageController::class, 'getEditForm'])->name('messages.edit.form');
    Route::put('/messages/{message}', [MessageController::class, 'edit'])->name('messages.edit');

    // Delete message
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.delete');
});
/*
|--------------------------------------------------------------------------
| Messages & Status Update
|--------------------------------------------------------------------------
*/

Route::post('/messages', [AdminController::class, 'storesmessage'])->name('messages.store');

Route::post('/users/{id}/update-status', [AdminController::class, 'updateStatus'])->name('users.updateStatus');

/*
|--------------------------------------------------------------------------
| Client Logout
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

require __DIR__.'/auth.php';
