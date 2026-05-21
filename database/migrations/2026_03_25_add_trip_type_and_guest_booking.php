<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add trip_type and return_date to bookings table
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('trip_type', ['one-way', 'round-trip'])->default('one-way')->after('status');
            $table->date('return_date')->nullable()->after('trip_type');
            $table->string('guest_email')->nullable()->after('return_date'); // for guest bookings
            $table->string('guest_phone')->nullable()->after('guest_email'); // for guest bookings
        });

        // Add schedule_date to bookings for easy reference
        Schema::table('bookings', function (Blueprint $table) {
            $table->date('departure_date')->nullable()->after('guest_phone');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['trip_type', 'return_date', 'guest_email', 'guest_phone', 'departure_date']);
        });
    }
};
