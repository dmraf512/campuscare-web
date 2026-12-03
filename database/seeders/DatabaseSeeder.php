<?php

namespace Database\Seeders;

use App\Models\KategoriFasilitas;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@campuscare.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@campuscare.test',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Mahasiswa',
            'email' => 'mahasiswa@campuscare.test',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        foreach (['Gedung A', 'Lapangan Basket', 'Masjid Kampus'] as $nama) {
            Lokasi::create(['nama' => $nama]);
        }

        foreach (['Listrik', 'Air', 'Bangunan', 'Furnitur'] as $nama) {
            KategoriFasilitas::create(['nama' => $nama]);
        }
    }
}
