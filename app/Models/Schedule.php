<?php

namespace App\Models;

class Schedule extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = ['flight_id','schedule_date','departure_time','aircraft_model'];
    protected $casts    = ['schedule_date' => 'date'];
    public function flight() { return $this->belongsTo(Flight::class); }
}