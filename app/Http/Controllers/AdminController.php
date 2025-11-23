<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    //
    public function view()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin_login');
    }

    // Admin Login

    public function store(Request $request)
    {
        // Validate input
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Attempt login using default guard (web)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Check the role and redirect accordingly
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif (Auth::user()->role === 'client') {
                return redirect()->route('dashboard'); // replace with your client route
            }

            // If role is something else, logout
            Auth::logout();

            return back()->withErrors([
                'email' => 'Unauthorized access.',
            ]);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    // Logout Admin
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    // Update User Status
    public function updateStatus(Request $request, $id)
    {
        $boarder = User::findOrFail($id);
        $boarder->status = $request->status;
        $boarder->save();

        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    public function deleteConversation(User $user)
    {
        try {
            DB::transaction(function () use ($user) {
                // Delete all messages between admin and this user
                Message::where(function ($query) use ($user) {
                    $query->where('sender_id', auth()->id())
                        ->where('receiver_id', $user->id);
                })->orWhere(function ($query) use ($user) {
                    $query->where('sender_id', $user->id)
                        ->where('receiver_id', auth()->id());
                })->delete();

                // Log the action
                \Log::info('Admin deleted conversation', [
                    'admin_id' => auth()->id(),
                    'user_id' => $user->id,
                    'deleted_at' => now(),
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'Conversation deleted successfully',
            ]);

        } catch (\Exception $e) {
            \Log::error('Error deleting conversation: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete conversation',
            ], 500);
        }
    }

    public function deleteMessage(Message $message)
    {
        $isAdmin = request()->json('is_admin', true);

        // Admin can delete any message
        if (! $isAdmin && $message->sender_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Log admin actions for audit trail
        if ($isAdmin && $message->sender_id !== auth()->id()) {
            \Log::info('Admin message deletion', [
                'admin_id' => auth()->id(),
                'message_id' => $message->id,
                'sender_id' => $message->sender_id,
                'deleted_at' => now(),
            ]);
        }

        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully',
            'deleted_by_admin' => $isAdmin && $message->sender_id !== auth()->id(),
        ]);
    }

    public function checkNewMessages(User $user, $lastMessageId)
    {
        try {
            $newMessages = Message::where('id', '>', $lastMessageId)
                ->where(function ($query) use ($user) {
                    $query->where('sender_id', $user->id)
                        ->where('receiver_id', auth()->id());
                })
                ->with('sender')
                ->orderBy('created_at', 'asc')
                ->get();

            return response()->json([
                'new_messages' => $newMessages,
                'last_checked' => now(),
                'user_id' => $user->id,
                'last_message_id' => $lastMessageId,
            ]);

        } catch (\Exception $e) {
            \Log::error('Error checking new messages: '.$e->getMessage());

            return response()->json([
                'new_messages' => [],
                'error' => 'Failed to check new messages',
            ], 500);
        }
    }
}
