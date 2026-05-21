<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();     // e.g. BK12345
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('flight_id')->constrained('flights')->cascadeOnDelete();
            $table->string('passenger_name');
            $table->integer('num_passengers');
            $table->decimal('amount', 10, 2);
            $table->string('seat_preference')->default('Any'); // Any / Aisle / Window
            $table->string('payment_method')->default('Card');
            $table->enum('status', [
                'Pending',
                'Pending Payment',
                'Pending (Pay on Arrival)',
                'Confirmed',
                'Confirmed (Pay on Arrival)',
                'Checked-in',
                'Cancelled',
                'Refunded',
                'Failed',
            ])->default('Pending');
            $table->json('assigned_seats')->nullable();   // ["S1","S2"]
            $table->text('e_ticket')->nullable();         // base64 encoded
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};