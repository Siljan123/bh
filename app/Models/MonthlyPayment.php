<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MonthlyPayment extends Model
{
    //
    protected $fillable = [
        'booking_id',
        'user_id',
        'payment_year',
        'payment_month',
        'due_date',
        'paid_date',
        'amount',
        'status',
        'payment_type',
        'months_covered',
        'payment_method',
        'reference_number',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_date' => 'date',
        'amount' => 'decimal:2',
        'months_covered' => 'integer',
    ];

    // Relationships
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessors
    public function getMonthNameAttribute()
    {
        if (! $this->payment_month) {
            return __('Unknown');
        }

        return Carbon::createFromDate($this->payment_year ?? now()->year, $this->payment_month, 1)->format('F');
    }

    public function getIsOverdueAttribute()
    {
        return $this->status === 'Pending'
            && $this->due_date !== null
            && now()->greaterThan($this->due_date);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'Paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'Pending')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now());
    }
}
