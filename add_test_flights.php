<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Check if flights exist
$sw108 = DB::table('flights')->where('flight_number', 'SW108')->exists();
$sw109 = DB::table('flights')->where('flight_number', 'SW109')->exists();

if (!$sw108) {
    DB::table('flights')->insert([
        'flight_number' => 'SW108',
        'aircraft_id' => 2,
        'from_city' => 'Cagayan de Oro (CDO)',
        'to_city' => 'Manila (MNL)',
        'departure_time' => '07:00 AM',
        'arrival_time' => '08:45 AM',
        'duration' => '1h 45m',
        'price' => 3290.00,
        'available_seats' => 70,
        'assigned_seats' => 0,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    echo "✓ SW108 (CDO → Manila) flight added\n";
} else {
    echo "✓ SW108 already exists\n";
}

if (!$sw109) {
    DB::table('flights')->insert([
        'flight_number' => 'SW109',
        'aircraft_id' => 2,
        'from_city' => 'Manila (MNL)',
        'to_city' => 'Cagayan de Oro (CDO)',
        'departure_time' => '03:00 PM',
        'arrival_time' => '04:45 PM',
        'duration' => '1h 45m',
        'price' => 3290.00,
        'available_seats' => 70,
        'assigned_seats' => 0,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    echo "✓ SW109 (Manila → CDO) flight added\n";
} else {
    echo "✓ SW109 already exists\n";
}

// Add schedules for testing
$flight8 = DB::table('flights')->where('flight_number', 'SW108')->first();
$flight9 = DB::table('flights')->where('flight_number', 'SW109')->first();

if ($flight8 && $flight9) {
    // Add schedules for March 25-31
    for ($day = 25; $day <= 31; $day++) {
        $date = "2026-03-$day";
        
        if (!DB::table('schedules')->where('flight_id', $flight8->id)->where('schedule_date', $date)->exists()) {
            DB::table('schedules')->insert([
                'flight_id' => $flight8->id,
                'schedule_date' => $date,
                'departure_time' => '07:00 AM',
                'aircraft_model' => 'Airbus A320',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
        
        if (!DB::table('schedules')->where('flight_id', $flight9->id)->where('schedule_date', $date)->exists()) {
            DB::table('schedules')->insert([
                'flight_id' => $flight9->id,
                'schedule_date' => $date,
                'departure_time' => '03:00 PM',
                'aircraft_model' => 'Airbus A320',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
    echo "✓ Schedules added for March 25-31\n";
}

echo "\n✅ Test flights setup complete!\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "OUTBOUND FLIGHT:\n";
echo "  Flight: SW108\n";
echo "  Route: Cagayan de Oro (CDO) → Manila (MNL)\n";
echo "  Time: 07:00 AM - 08:45 AM (1h 45m)\n";
echo "  Price: ₱3,290\n";
echo "  Aircraft: Airbus A320 (70 seats)\n\n";
echo "RETURN FLIGHT:\n";
echo "  Flight: SW109\n";
echo "  Route: Manila (MNL) → Cagayan de Oro (CDO)\n";
echo "  Time: 03:00 PM - 04:45 PM (1h 45m)\n";
echo "  Price: ₱3,290\n";
echo "  Aircraft: Airbus A320 (70 seats)\n\n";
echo "Available Dates: March 25-31, 2026\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
