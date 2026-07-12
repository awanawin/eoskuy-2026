<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // FIX REVISI UTAMA: Daftarkan paket 'Custom' formalitas agar sistem tidak salah mengambil Paket Silver!
        Package::updateOrCreate(
            ['name' => 'Custom'],
            [
                'price' => 0,
                'description' => 'Jalur kustomisasi layanan mandiri sesuai keinginan klien.'
            ]
        );

        Package::updateOrCreate(
            ['name' => 'Paket Silver Wedding'],
            [
                'price' => 15000000,
                'description' => "• Include Tenda & Dekorasi Standard\n• Sound System 3000 Watt\n• Kursi Tamu 100 Pcs\n• Kapasitas Undangan: Up to 300 Orang"
            ]
        );

        Package::updateOrCreate(
            ['name' => 'Paket Gold Wedding'],
            [
                'price' => 35000000,
                'description' => "• Dekorasi Pelaminan Premium Modern\n• Panggung & Sound System 5000 Watt\n• Kursi Futura + Cover 200 Pcs\n• MC Profesional & Live Akustik\n• Kapasitas Undangan: Up to 600 Orang"
            ]
        );

        Package::updateOrCreate(
            ['name' => 'Paket Platinum Luxury'],
            [
                'price' => 75000000,
                'description' => "• Full Wedding Organizer Team (6 Crew)\n• Dekorasi Megah Custom Theme\n• Sound System & Lighting Panggung Besar\n• Talent Musik Full Band\n• Foto & Video Dokumentasi Cinematic\n• Kapasitas Undangan: Up to 1000 Orang"
            ]
        );
    }
}
