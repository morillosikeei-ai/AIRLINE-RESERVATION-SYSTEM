<?php

namespace App\Models;

class Booking extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'booking_code','user_id','flight_id','passenger_name',
        'num_passengers','amount','seat_preference','payment_method',
        'status','assigned_seats','e_ticket','checked_in_at',
        'trip_type','return_date','guest_email','guest_phone','departure_date',
    ];
    protected $casts = [
        'assigned_seats' => 'array', 
        'checked_in_at' => 'datetime',
        'return_date' => 'date',
        'departure_date' => 'date',
    ];

    public function user()         { return $this->belongsTo(User::class); }
    public function flight()       { return $this->belongsTo(Flight::class); }
    public function transactions() { return $this->hasMany(Transaction::class); }
}