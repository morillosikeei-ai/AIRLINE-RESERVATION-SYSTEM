<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── USERS ───────────────────────────────────────────────────
        DB::table('users')->insert([
            ['name' => 'Admin User',     'email' => 'admin@ko',    'password' => Hash::make('admin123'), 'role' => 'admin',    'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Staff User',     'email' => 'staff@ko',    'password' => Hash::make('staff123'), 'role' => 'staff',    'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Customer User',  'email' => 'customer@ko', 'password' => Hash::make('cust123'),  'role' => 'customer', 'created_at' => now(), 'updated_at' => now()],
            // sample customers
            ['name' => 'Maria Santos',   'email' => 'maria.santos@example.com',   'password' => Hash::make('password'), 'role' => 'customer', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Jose Reyes',     'email' => 'jose.reyes@example.com',     'password' => Hash::make('password'), 'role' => 'customer', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ana Cruz',       'email' => 'ana.cruz@example.com',       'password' => Hash::make('password'), 'role' => 'customer', 'created_at' => now(), 'updated_at' => now()],
            // sample staff
            ['name' => 'Maria Gonzales', 'email' => 'maria.gonzales@skywing.ph',  'password' => Hash::make('staff123'), 'role' => 'staff',    'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Juan Dela Cruz', 'email' => 'juan.delacruz@skywing.ph',   'password' => Hash::make('staff123'), 'role' => 'staff',    'created_at' => now(), 'updated_at' => now()],
        ]);

        // ─── AIRCRAFT ────────────────────────────────────────────────
        DB::table('aircraft')->insert([
            ['model' => 'Boeing 737-800',    'capacity' => 189, 'created_at' => now(), 'updated_at' => now()],
            ['model' => 'Airbus A320',       'capacity' => 150, 'created_at' => now(), 'updated_at' => now()],
            ['model' => 'Boeing 777-300ER',  'capacity' => 345, 'created_at' => now(), 'updated_at' => now()],
            ['model' => 'Airbus A380',       'capacity' => 555, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ─── FLIGHTS ─────────────────────────────────────────────────
        DB::table('flights')->insert([
            ['flight_number' => 'SW101', 'aircraft_id' => 1, 'from_city' => 'Manila (MNL)',         'to_city' => 'Cebu (CEB)',             'departure_time' => '08:00 AM', 'arrival_time' => '09:30 AM', 'duration' => '1h 30m', 'price' => 2990.00, 'available_seats' => 45, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['flight_number' => 'SW102', 'aircraft_id' => 2, 'from_city' => 'Manila (MNL)',         'to_city' => 'Davao (DVO)',            'departure_time' => '02:00 PM', 'arrival_time' => '04:30 PM', 'duration' => '2h 30m', 'price' => 3490.00, 'available_seats' => 62, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['flight_number' => 'SW103', 'aircraft_id' => 1, 'from_city' => 'Cebu (CEB)',           'to_city' => 'Iloilo (ILO)',           'departure_time' => '06:30 AM', 'arrival_time' => '07:45 AM', 'duration' => '1h 15m', 'price' => 1890.00, 'available_seats' => 28, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['flight_number' => 'SW104', 'aircraft_id' => 3, 'from_city' => 'Manila (MNL)',         'to_city' => 'Bacolod (BCD)',          'departure_time' => '10:30 AM', 'arrival_time' => '12:00 PM', 'duration' => '1h 30m', 'price' => 2490.00, 'available_seats' => 35, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['flight_number' => 'SW105', 'aircraft_id' => 1, 'from_city' => 'Cebu (CEB)',           'to_city' => 'Manila (MNL)',           'departure_time' => '04:00 PM', 'arrival_time' => '05:45 PM', 'duration' => '1h 45m', 'price' => 3190.00, 'available_seats' => 50, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['flight_number' => 'SW106', 'aircraft_id' => 1, 'from_city' => 'Davao (DVO)',          'to_city' => 'General Santos (GES)',   'departure_time' => '07:00 AM', 'arrival_time' => '08:30 AM', 'duration' => '1h 30m', 'price' => 1690.00, 'available_seats' => 40, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['flight_number' => 'SW107', 'aircraft_id' => 1, 'from_city' => 'Manila (MNL)',         'to_city' => 'Tagaytay (TAG)',         'departure_time' => '11:00 AM', 'arrival_time' => '11:45 AM', 'duration' => '45m',    'price' => 1290.00, 'available_seats' => 80, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
            // TEST FLIGHTS: CDO <-> Manila Round Trip
            ['flight_number' => 'SW108', 'aircraft_id' => 2, 'from_city' => 'Cagayan de Oro (CDO)', 'to_city' => 'Manila (MNL)',           'departure_time' => '07:00 AM', 'arrival_time' => '08:45 AM', 'duration' => '1h 45m', 'price' => 3290.00, 'available_seats' => 70, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['flight_number' => 'SW109', 'aircraft_id' => 2, 'from_city' => 'Manila (MNL)',         'to_city' => 'Cagayan de Oro (CDO)',   'departure_time' => '03:00 PM', 'arrival_time' => '04:45 PM', 'duration' => '1h 45m', 'price' => 3290.00, 'available_seats' => 70, 'assigned_seats' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ─── SCHEDULES ───────────────────────────────────────────────
        DB::table('schedules')->insert([
            ['flight_id' => 1, 'schedule_date' => '2026-02-20', 'departure_time' => '08:00 AM', 'aircraft_model' => 'Boeing 737-800',   'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 2, 'schedule_date' => '2026-02-25', 'departure_time' => '02:00 PM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 3, 'schedule_date' => '2026-03-05', 'departure_time' => '06:30 AM', 'aircraft_model' => 'Boeing 737-800',   'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 1, 'schedule_date' => '2026-02-22', 'departure_time' => '08:00 AM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 4, 'schedule_date' => '2026-02-21', 'departure_time' => '10:30 AM', 'aircraft_model' => 'Boeing 777-300ER', 'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 2, 'schedule_date' => '2026-02-23', 'departure_time' => '02:00 PM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 5, 'schedule_date' => '2026-02-24', 'departure_time' => '04:00 PM', 'aircraft_model' => 'Boeing 737-800',   'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 1, 'schedule_date' => '2026-02-26', 'departure_time' => '08:00 AM', 'aircraft_model' => 'Boeing 777-300ER', 'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 3, 'schedule_date' => '2026-02-27', 'departure_time' => '06:30 AM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 6, 'schedule_date' => '2026-02-28', 'departure_time' => '07:00 AM', 'aircraft_model' => 'Boeing 737-800',   'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 4, 'schedule_date' => '2026-03-01', 'departure_time' => '10:30 AM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 7, 'schedule_date' => '2026-03-02', 'departure_time' => '11:00 AM', 'aircraft_model' => 'Boeing 737-800',   'created_at' => now(), 'updated_at' => now()],
            // TEST FLIGHTS: CDO <-> Manila schedules for testing
            ['flight_id' => 8, 'schedule_date' => '2026-03-25', 'departure_time' => '07:00 AM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 8, 'schedule_date' => '2026-03-26', 'departure_time' => '07:00 AM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 8, 'schedule_date' => '2026-03-27', 'departure_time' => '07:00 AM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 8, 'schedule_date' => '2026-03-28', 'departure_time' => '07:00 AM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 9, 'schedule_date' => '2026-03-25', 'departure_time' => '03:00 PM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 9, 'schedule_date' => '2026-03-26', 'departure_time' => '03:00 PM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 9, 'schedule_date' => '2026-03-27', 'departure_time' => '03:00 PM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
            ['flight_id' => 9, 'schedule_date' => '2026-03-28', 'departure_time' => '03:00 PM', 'aircraft_model' => 'Airbus A320',      'created_at' => now(), 'updated_at' => now()],
        ]);

        // ─── BOOKINGS ─────────────────────────────────────────────────
        // user_id 4 = Maria Santos, 5 = Jose Reyes, 6 = Ana Cruz
        DB::table('bookings')->insert([
            ['booking_code' => 'BK001', 'user_id' => 4, 'flight_id' => 1, 'passenger_name' => 'Maria Santos', 'num_passengers' => 1, 'amount' => 2990.00, 'seat_preference' => 'Any',    'payment_method' => 'Credit Card', 'status' => 'Confirmed', 'assigned_seats' => json_encode(['12A']),          'e_ticket' => 'TK-001', 'checked_in_at' => null, 'created_at' => now(), 'updated_at' => now()],
            ['booking_code' => 'BK002', 'user_id' => 5, 'flight_id' => 2, 'passenger_name' => 'Jose Reyes',   'num_passengers' => 2, 'amount' => 6980.00, 'seat_preference' => 'Window', 'payment_method' => 'GCash',       'status' => 'Confirmed', 'assigned_seats' => json_encode(['15B','15C']),    'e_ticket' => 'TK-002', 'checked_in_at' => null, 'created_at' => now(), 'updated_at' => now()],
            ['booking_code' => 'BK003', 'user_id' => 6, 'flight_id' => 3, 'passenger_name' => 'Ana Cruz',     'num_passengers' => 1, 'amount' => 1890.00, 'seat_preference' => 'Aisle',  'payment_method' => 'PayMaya',     'status' => 'Confirmed', 'assigned_seats' => json_encode(['8D']),           'e_ticket' => 'TK-003', 'checked_in_at' => null, 'created_at' => now(), 'updated_at' => now()],
            ['booking_code' => 'BK004', 'user_id' => 4, 'flight_id' => 1, 'passenger_name' => 'Maria Santos', 'num_passengers' => 3, 'amount' => 8970.00, 'seat_preference' => 'Any',    'payment_method' => 'Credit Card', 'status' => 'Pending Payment', 'assigned_seats' => null,                     'e_ticket' => null,     'checked_in_at' => null, 'created_at' => now(), 'updated_at' => now()],
            ['booking_code' => 'BK005', 'user_id' => 4, 'flight_id' => 2, 'passenger_name' => 'Maria Santos', 'num_passengers' => 2, 'amount' => 6980.00, 'seat_preference' => 'Any',    'payment_method' => 'PayMaya',     'status' => 'Confirmed', 'assigned_seats' => json_encode(['20A','20B']),    'e_ticket' => 'TK-004', 'checked_in_at' => null, 'created_at' => now(), 'updated_at' => now()],
            ['booking_code' => 'BK006', 'user_id' => 4, 'flight_id' => 3, 'passenger_name' => 'Maria Santos', 'num_passengers' => 1, 'amount' => 1890.00, 'seat_preference' => 'Any',    'payment_method' => 'GCash',       'status' => 'Cancelled', 'assigned_seats' => null,                         'e_ticket' => null,     'checked_in_at' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ─── TRANSACTIONS ─────────────────────────────────────────────
        $bk1 = DB::table('bookings')->where('booking_code','BK001')->value('id');
        $bk2 = DB::table('bookings')->where('booking_code','BK002')->value('id');
        $bk3 = DB::table('bookings')->where('booking_code','BK003')->value('id');
        $bk5 = DB::table('bookings')->where('booking_code','BK005')->value('id');
        $bk6 = DB::table('bookings')->where('booking_code','BK006')->value('id');

        DB::table('transactions')->insert([
            ['transaction_code' => 'TX0001', 'booking_id' => $bk1, 'payment_method' => 'Credit Card', 'amount' => 2990.00, 'status' => 'Success',   'reference' => 'CC-xxxx-1234',  'created_at' => '2026-02-10 14:30:00', 'updated_at' => now()],
            ['transaction_code' => 'TX0002', 'booking_id' => $bk2, 'payment_method' => 'GCash',       'amount' => 6980.00, 'status' => 'Success',   'reference' => 'GC-0917-2024',  'created_at' => '2026-02-12 10:15:00', 'updated_at' => now()],
            ['transaction_code' => 'TX0003', 'booking_id' => $bk3, 'payment_method' => 'PayMaya',     'amount' => 1890.00, 'status' => 'Success',   'reference' => 'PM-8765-5432',  'created_at' => '2026-02-14 16:45:00', 'updated_at' => now()],
            ['transaction_code' => 'TX0004', 'booking_id' => $bk5, 'payment_method' => 'PayMaya',     'amount' => 6980.00, 'status' => 'Success',   'reference' => 'PM-4321-8765',  'created_at' => '2026-02-13 09:20:00', 'updated_at' => now()],
            ['transaction_code' => 'TX0005', 'booking_id' => $bk6, 'payment_method' => 'GCash',       'amount' => 1890.00, 'status' => 'Cancelled', 'reference' => 'GC-1111-2222',  'created_at' => '2026-02-11 11:00:00', 'updated_at' => now()],
        ]);
    }
};