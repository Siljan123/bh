<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;

class Message extends Model
{
    //
    use HasFactory, Notifiable;

    protected $fillable = [
        'message',
        'sender_id',
        'receiver_id',
        'sender_type', // 'user' or 'admin'
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    // Sender of the message
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Receiver of the message
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Scope for unread messages
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    // Check if message can be deleted (only by sender)
    public function canDelete()
    {
        return $this->sender_id === Auth::id();
    }

    // Check if message is read
    public function isRead()
    {
        return ! is_null($this->read_at);
    }

    // Mark message as read
    public function markAsRead()
    {
        if (is_null($this->read_at)) {
            $this->update(['read_at' => now()]);
        }
    }
}
