<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique();   // e.g. TX12345
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('payment_method');              // Card / GCash / PayMaya / Pay on Arrival
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['Success', 'Failed', 'Cancelled', 'Recorded'])->default('Success');
            $table->string('reference')->nullable();       // GCash/PayMaya/Card ref
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};