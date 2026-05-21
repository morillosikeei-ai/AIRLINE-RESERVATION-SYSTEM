<?php

namespace App\Models;

class Aircraft extends \Illuminate\Database\Eloquent\Model
{
    protected $fillable = ['model', 'capacity', 'is_under_maintenance', 'maintenance_reason', 'maintenance_start', 'maintenance_end'];
    
    protected $casts = [
        'is_under_maintenance' => 'boolean',
        'maintenance_start' => 'datetime',
        'maintenance_end' => 'datetime',
    ];
    
    public function flights() { return $this->hasMany(Flight::class); }
}