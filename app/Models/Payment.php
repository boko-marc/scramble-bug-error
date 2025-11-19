<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{

    protected $table = 'payments';

    protected $fillable = [
        'payment_method',
        'amount',
        'action',
        'user_id',
        'plan_id',
        'failure_reason',
        'status'
    ];





    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payment) {
            //get payments with soft deleted
            $payment->code = 'TXN-' . date('Ymd') . '-' . str_pad(
                Payment::count() + 1,
                4,
                '0',
                STR_PAD_LEFT
            );
        });
    }
}
