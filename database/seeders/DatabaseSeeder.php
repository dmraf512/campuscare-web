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

        $lokasi = [
            ['nama' => 'Lapangan', 'jenis' => 'lapangan'],
            ['nama' => 'Gedung J', 'jenis' => 'gedung'],
            ['nama' => 'Masjid', 'jenis' => 'masjid'],
            ['nama' => 'Kantin', 'jenis' => 'lainnya'],
            ['nama' => 'Parkiran', 'jenis' => 'lainnya'],
        ];

        foreach ($lokasi as $item) {
            Lokasi::create($item);
        }

        foreach (['Ruang Kelas', 'Keamanan', 'Kelistrikan', 'Jaringan', 'Bangunan', 'Lainnya'] as $nama) {
            KategoriFasilitas::create(['nama' => $nama]);
        }
    }
}
