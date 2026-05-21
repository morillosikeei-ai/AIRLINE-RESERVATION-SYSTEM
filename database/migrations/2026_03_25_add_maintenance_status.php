<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('aircraft', function (Blueprint $table) {
            $table->boolean('is_under_maintenance')->default(false)->after('capacity');
            $table->string('maintenance_reason')->nullable()->after('is_under_maintenance');
            $table->timestamp('maintenance_start')->nullable()->after('maintenance_reason');
            $table->timestamp('maintenance_end')->nullable()->after('maintenance_start');
        });
    }

    public function down(): void
    {
        Schema::table('aircraft', function (Blueprint $table) {
            $table->dropColumn(['is_under_maintenance', 'maintenance_reason', 'maintenance_start', 'maintenance_end']);
        });
    }
};
