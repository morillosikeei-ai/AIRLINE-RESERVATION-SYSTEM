<?php

namespace App\Models;

class Flight extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = [
        'flight_number','aircraft_id','from_city','to_city',
        'departure_time','arrival_time','duration','price',
        'available_seats','assigned_seats',
    ];
    public function aircraft()  { return $this->belongsTo(Aircraft::class); }
    public function bookings()  { return $this->hasMany(Booking::class); }
    public function schedules() { return $this->hasMany(Schedule::class); }
}