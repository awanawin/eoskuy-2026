<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Katering Premium (Otomatis memicu perkalian kuantiti pax di kalkulator baru kita)
        Service::updateOrCreate(
            ['name' => 'Prasmanan Katering Premium'],
            [
                'category' => 'Katering', // Keyword penting yang dibaca logic kita
                'base_price' => 55000     // Harga per porsi / per orang
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Gubukan / Stall Kambing Guling'],
            [
                'category' => 'Katering',
                'base_price' => 35000
            ]
        );

        // Kategori Dekorasi & Setup (Flat Price)
        Service::updateOrCreate(
            ['name' => 'Dekorasi Pelaminan Adat / Modern'],
            [
                'category' => 'Dekorasi',
                'base_price' => 7500000
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Tenda Roder Eksklusif (per unit)'],
            [
                'category' => 'Dekorasi',
                'base_price' => 3000000
            ]
        );

        // Kategori Entertainment (Flat Price)
        Service::updateOrCreate(
            ['name' => 'Live Music Akustik'],
            [
                'category' => 'Entertainment',
                'base_price' => 2500000
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Organ Tunggal + Penyanyi (Dangdut/Pop)'],
            [
                'category' => 'Entertainment',
                'base_price' => 1800000
            ]
        );

        Service::updateOrCreate(
            ['name' => 'MC Profesional Acara'],
            [
                'category' => 'Entertainment',
                'base_price' => 1500000
            ]
        );

        // Kategori Dokumentasi (Flat Price)
        Service::updateOrCreate(
            ['name' => 'Foto & Video Cinematic Liputan'],
            [
                'category' => 'Dokumentasi',
                'base_price' => 4000000
            ]
        );

        Service::updateOrCreate(
            ['name' => 'Foto Booth Instan Langsung Cetak'],
            [
                'category' => 'Dokumentasi',
                'base_price' => 2500000
            ]
        );
    }
}
