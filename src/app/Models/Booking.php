<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'event_name',
        'event_type',
        'event_date',
        'total_guests',
        'catering_quantity', // <- FIX REVISI: Mengizinkan mass assignment kuantiti katering
        'phone',
        'budget',
        'package_id',
        'total_price',
        'status',
        'payment_proof'
    ];

    // Relasi ke Paket Utama (Pondasi Awal)
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    // Relasi ke Item Kustomisasi Layanan Eceran
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'booking_items')
                    ->withPivot('price')
                    ->withTimestamps();
    }
}
