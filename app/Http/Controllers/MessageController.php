<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $currentUser = Auth::user();

        if ($currentUser->role === 'admin') {
            // Admin sees all conversations with users
            $conversations = User::where('role', 'user')
                ->where(function ($query) use ($currentUser) {
                    $query->whereHas('sentMessages', function ($q) use ($currentUser) {
                        $q->where('receiver_id', $currentUser->id);
                    })
                        ->orWhereHas('receivedMessages', function ($q) use ($currentUser) {
                            $q->where('sender_id', $currentUser->id);
                        });
                })
                ->withCount(['sentMessages as unread_count' => function ($query) use ($currentUser) {
                    $query->where('receiver_id', $currentUser->id)
                        ->whereNull('read_at');
                }])
                ->get();

            return view('admin.messages.index', compact('conversations'));
        } else {
            // User sees their conversation with admin
            $admin = User::where('role', 'admin')->first();

            if (! $admin) {
                return back()->with('error', 'No admin user found.');
            }

            // Get messages between user and admin
            $messages = Message::where(function ($query) use ($currentUser, $admin) {
                $query->where('sender_id', $currentUser->id)
                    ->where('receiver_id', $admin->id);
            })
                ->orWhere(function ($query) use ($currentUser, $admin) {
                    $query->where('sender_id', $admin->id)
                        ->where('receiver_id', $currentUser->id);
                })
                ->with(['sender', 'receiver'])
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark admin's messages as read
            Message::where('sender_id', $admin->id)
                ->where('receiver_id', $currentUser->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            return view('client.messages.index', compact('messages', 'admin'));
        }
    }

    // Show specific conversation (for admin)
    public function show($userId)
    {
        $admin = Auth::user();
        $user = User::where('id', $userId)->where('role', 'user')->firstOrFail();

        // Get messages between admin and specific user
        $messages = Message::where(function ($query) use ($admin, $user) {
            $query->where('sender_id', $admin->id)
                ->where('receiver_id', $user->id);
        })
            ->orWhere(function ($query) use ($admin, $user) {
                $query->where('sender_id', $user->id)
                    ->where('receiver_id', $admin->id);
            })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark user's messages as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $admin->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('admin.messages.show', compact('messages', 'user'));
    }

    // Send message from user to admin
    public function storeFromUser(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            return back()->with('error', 'No admin user found.');
        }

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $admin->id,
            'sender_type' => 'user',
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully!');
    }

    // Send message from admin to user
    public function storeFromAdmin(Request $request, $userId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $user = User::where('id', $userId)->where('role', 'user')->firstOrFail();

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'sender_type' => 'admin',
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully!');
    }

    // Get unread message count
    public function getUnreadCount()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return Message::where('receiver_id', $user->id)
                ->where('sender_type', 'user')
                ->whereNull('read_at')
                ->count();
        } else {
            $admin = User::where('role', 'admin')->first();
            if ($admin) {
                return Message::where('receiver_id', $user->id)
                    ->where('sender_id', $admin->id)
                    ->whereNull('read_at')
                    ->count();
            }

            return 0;
        }
    }

    // Get messages for real-time updates (AJAX)
    public function getMessages($userId = null)
    {
        $currentUser = Auth::user();

        if ($currentUser->role === 'admin' && $userId) {
            $user = User::where('id', $userId)->where('role', 'user')->firstOrFail();

            $messages = Message::with(['sender', 'receiver'])
                ->where(function ($query) use ($currentUser, $user) {
                    $query->where(function ($q) use ($currentUser, $user) {
                        $q->where('sender_id', $currentUser->id)
                            ->where('receiver_id', $user->id);
                    })->orWhere(function ($q) use ($currentUser, $user) {
                        $q->where('sender_id', $user->id)
                            ->where('receiver_id', $currentUser->id);
                    });
                })
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark user's messages as read
            Message::where('sender_id', $user->id)
                ->where('receiver_id', $currentUser->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

        } else {
            $admin = User::where('role', 'admin')->first();

            $messages = Message::with(['sender', 'receiver'])
                ->where(function ($query) use ($currentUser, $admin) {
                    $query->where(function ($q) use ($currentUser, $admin) {
                        $q->where('sender_id', $currentUser->id)
                            ->where('receiver_id', $admin->id);
                    })->orWhere(function ($q) use ($currentUser, $admin) {
                        $q->where('sender_id', $admin->id)
                            ->where('receiver_id', $currentUser->id);
                    });
                })
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark admin's messages as read
            Message::where('sender_id', $admin->id)
                ->where('receiver_id', $currentUser->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return response()->json([
            'messages' => $messages,
            'current_user_id' => $currentUser->id,
        ]);
    }

    // Send message via AJAX
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
            'receiver_id' => 'required|exists:users,id',
        ]);

        try {
            $message = Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $request->receiver_id,
                'sender_type' => Auth::user()->role === 'admin' ? 'admin' : 'user',
                'message' => $request->message,
            ]);

            $message->load(['sender', 'receiver']);

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message.',
            ], 500);
        }
    }

    // Delete message (soft delete)
    public function destroy(Request $request, Message $message)
    {
        $isAdmin = $request->json('is_admin') || Auth::user()->role === 'admin';

        // Admin can delete any message, users can only delete their own
        if (! $isAdmin && $message->sender_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Log admin actions for audit trail
        if ($isAdmin && $message->sender_id !== Auth::id()) {
            \Log::info('Admin message deletion', [
                'admin_id' => Auth::id(),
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

    // Check for new messages
    public function checkNewMessages($lastMessageId = 0)
    {
        $currentUser = Auth::user();

        if ($currentUser->role === 'admin') {
            $newMessages = Message::with(['sender', 'receiver'])
                ->where('receiver_id', $currentUser->id)
                ->where('id', '>', $lastMessageId)
                ->whereNull('read_at')
                ->get();

        } else {
            $admin = User::where('role', 'admin')->first();

            $newMessages = Message::with(['sender', 'receiver'])
                ->where('receiver_id', $currentUser->id)
                ->where('sender_id', $admin->id)
                ->where('id', '>', $lastMessageId)
                ->whereNull('read_at')
                ->get();
        }

        // Mark as read
        foreach ($newMessages as $message) {
            $message->markAsRead();
        }

        return response()->json([
            'new_messages' => $newMessages,
            'count' => $newMessages->count(),
        ]);
    }

    // Specific method for admin conversation polling
    public function checkAdminConversation($userId, $lastMessageId = 0)
    {
        $admin = Auth::user();
        $user = User::where('id', $userId)->where('role', 'user')->firstOrFail();

        // Get new messages from this specific user
        $newMessages = Message::where('sender_id', $user->id)
            ->where('receiver_id', $admin->id)
            ->where('id', '>', $lastMessageId)
            ->whereNull('read_at')
            ->with(['sender', 'receiver'])
            ->get();

        // Mark as read
        if ($newMessages->count() > 0) {
            Message::where('sender_id', $user->id)
                ->where('receiver_id', $admin->id)
                ->where('id', '>', $lastMessageId)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        \Log::info("Admin conversation check - Admin: {$admin->id}, User: {$userId}, LastID: {$lastMessageId}, Found: ".$newMessages->count());

        return response()->json([
            'new_messages' => $newMessages,
            'count' => $newMessages->count(),
        ]);
    }

    public function conversationCounts(Request $request)
    {
        $lastUpdate = $request->query('last_update');

        // Example logic — adjust to match your DB structure
        $query = Message::query()
            ->select('sender_id')
            ->selectRaw('COUNT(*) as message_count')
            ->groupBy('sender_id');

        if ($lastUpdate) {
            $query->where('created_at', '>', $lastUpdate);
        }

        $conversations = $query->get();

        return response()->json([
            'conversations' => $conversations,
            'last_updated' => now(),
            'new_messages_count' => Message::where('created_at', '>', $lastUpdate)->count(),
        ]);
    }
}
