<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT AKUN ADMIN (Super User)
        // ID: 1
        User::factory()->create([
            'name' => 'Admin Vyber',
            'email' => 'admin@vybertrack.com',
            'password' => bcrypt('password'),
        ]);

        // 2. BUAT AKUN KARYAWAN (User Biasa)
        // ID: 2
        $karyawan = User::factory()->create([
            'name' => 'Budi Staff',
            'email' => 'staff@vybertrack.com', // Login pake ini nanti
            'password' => bcrypt('password'),
        ]);

        // 3. BUAT TIKET MILIK KARYAWAN (Budi)
        // Ini tiket yang BISA diedit oleh Budi
        Ticket::factory(5)->create([
            'user_id' => $karyawan->id,
            'title' => 'Laporan Proyek Web (Milik Sendiri)',
            'status' => 'open',
            'priority' => 'high',
        ]);

        // 4. BUAT TIKET ORANG LAIN (Random)
        // Ini tiket yang GABISA diedit oleh Budi (Forbidden)
        User::factory(5)->create()->each(function ($user) {
            Ticket::factory(2)->create([
                'user_id' => $user->id,
                'title' => 'Tiket Orang Lain (Terkunci)',
                'status' => 'resolved',
            ]);
        });
    }
}