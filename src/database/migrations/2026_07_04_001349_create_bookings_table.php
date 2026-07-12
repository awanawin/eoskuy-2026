<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Tabel Utama Pemesanan
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('event_name');
            $table->date('event_date');
            $table->string('phone');
            $table->integer('total_guests');
            $table->foreignId('package_id')->constrained()->cascadeOnDelete(); // Pondasi Paket Dasar
            $table->decimal('total_price', 12, 2)->default(0); // Hasil kalkulasi real-time
            $table->string('status')->default('Menunggu Pembayaran'); // Mengikuti State di PRD
            $table->string('payment_proof')->nullable(); // Upload bukti transfer
            $table->timestamps();
            $table->integer('catering_quantity')->default(0);
        });

        // Tabel Pivot untuk Layanan Kustom Tambahan
        Schema::create('booking_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->decimal('price', 12, 2); // Mengunci harga pas deal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_items');
        Schema::dropIfExists('bookings');
    }
};
