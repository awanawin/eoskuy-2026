<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Super Admin (Bisa tembus Filament & front-end)
        $admin = User::updateOrCreate(
            ['email' => 'admin@admin.com'], // Cek field email biar ga double
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'admin' // <- KUNCI UTAMA: Isi kolom role native database!
            ]
        );
        // Tetap pasang ini jika project lu pake Spatie Permission untuk logic guard lain
        if (method_exists($admin, 'assignRole')) {
            $admin->assignRole('super_admin');
        }

        // 2. Akun User Biasa / Klien
        $user = User::updateOrCreate(
            ['email' => 'user@admin.com'],
            [
                'name' => 'User Account',
                'password' => Hash::make('password'),
                'role' => 'client' // <- Set ke client biar jadi akun tester pelanggan depan
            ]
        );
        if (method_exists($user, 'assignRole')) {
            $user->assignRole('user');
        }
    }
}
