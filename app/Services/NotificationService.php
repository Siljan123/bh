<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserNotification;

class NotificationService
{
    /**
     * Create a new class instance.
     */
    public static function create(User $user, string $type, string $title, string $message, array $data = [])
    {
        return UserNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    public static function paymentSuccess($payment)
    {
        return self::create(
            $payment->user,
            'payment_success',
            'Payment Successful',
            "Your {$payment->payment_type} payment for {$payment->monthName} {$payment->payment_year} has been successfully processed. Amount: ₱".number_format($payment->amount, 2),
            [
                'payment_id' => $payment->id,
                'booking_id' => $payment->booking_id,
                'amount' => $payment->amount,
                'months_covered' => $payment->months_covered,
            ]
        );
    }

    public static function paymentPending($payment)
    {
        return self::create(
            $payment->user,
            'payment_pending',
            'Payment Pending',
            "Your {$payment->payment_type} payment for {$payment->monthName} {$payment->payment_year} is pending verification. Amount: ₱".number_format($payment->amount, 2),
            [
                'payment_id' => $payment->id,
                'booking_id' => $payment->booking_id,
                'amount' => $payment->amount,
                'months_covered' => $payment->months_covered,
            ]
        );
    }

    public static function paymentOverdue($payment)
    {
        return self::create(
            $payment->user,
            'payment_overdue',
            'Payment Overdue',
            "Your {$payment->payment_type} payment for {$payment->monthName} {$payment->payment_year} is overdue. Please settle your payment immediately. Amount: ₱".number_format($payment->amount, 2),
            [
                'payment_id' => $payment->id,
                'booking_id' => $payment->booking_id,
                'amount' => $payment->amount,
                'months_covered' => $payment->months_covered,
                'due_date' => $payment->due_date,
            ]
        );
    }
}
