<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('event_type')->after('event_name')->nullable(); // Pernikahan, Ulang Tahun, dll.
            $table->decimal('budget', 12, 2)->after('total_guests')->default(0); // Budget dari klien
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['event_type', 'budget']);
        });
    }
};
