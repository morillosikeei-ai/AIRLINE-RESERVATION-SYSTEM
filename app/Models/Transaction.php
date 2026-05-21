<?php

namespace App\Models;

class Transaction extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'transaction_code','booking_id','payment_method',
        'amount','status','reference',
    ];
    public function booking() { return $this->belongsTo(Booking::class); }
}