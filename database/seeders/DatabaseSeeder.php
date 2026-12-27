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
       User::updateOrCreate(
        ['email' => 'admin@campuscare.test'],
        [
        'name' => 'Admin',
        'password' => Hash::make('password'),
        'role' => 'admin',
        ]);

       User::updateOrCreate(
            ['email' => 'petugas@campuscare.test'],
            [
                'name' => 'Petugas',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@campuscare.test'],
            [
                'name' => 'Mahasiswa',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]
        );

        $lokasi = [
            ['nama' => 'Lapangan', 'jenis' => 'lapangan'],
            ['nama' => 'Gedung J', 'jenis' => 'gedung'],
            ['nama' => 'Masjid', 'jenis' => 'masjid'],
            ['nama' => 'Kantin', 'jenis' => 'lainnya'],
            ['nama' => 'Parkiran', 'jenis' => 'lainnya'],
        ];

        $this->call([
                UserSeeder::class,
            ]);

        foreach ($lokasi as $item) {
            Lokasi::create($item);
        }

        foreach (['Ruang Kelas', 'Keamanan', 'Kelistrikan', 'Jaringan', 'Bangunan', 'Lainnya'] as $nama) {
            KategoriFasilitas::create(['nama' => $nama]);
        }
    }
}
