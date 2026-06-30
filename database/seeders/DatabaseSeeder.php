<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Kr;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin SIAKAD',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $mhsUser = User::create([
            'name' => 'Mahasiswa Demo',
            'email' => 'mahasiswa@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        Dosen::insert([
            ['nidn' => '1000000001', 'nama' => 'Dr. Andi Saputra', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '1000000002', 'nama' => 'Siti Nurhaliza, M.Kom', 'created_at' => now(), 'updated_at' => now()],
            ['nidn' => '1000000003', 'nama' => 'Budi Santoso, S.T., M.T.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Mahasiswa::insert([
            ['npm' => '2300000001', 'nidn' => '1000000001', 'user_id' => $mhsUser->id, 'nama' => 'Mahasiswa Demo', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2300000002', 'nidn' => '1000000002', 'user_id' => null, 'nama' => 'Rani Permata', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2300000003', 'nidn' => '1000000003', 'user_id' => null, 'nama' => 'Dika Pratama', 'created_at' => now(), 'updated_at' => now()],
        ]);

        MataKuliah::insert([
            ['kode_matakuliah' => 'IF534001', 'nama_matakuliah' => 'Pemrograman Web II', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF534002', 'nama_matakuliah' => 'Basis Data', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF534003', 'nama_matakuliah' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF534004', 'nama_matakuliah' => 'Interaksi Manusia Komputer', 'sks' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Jadwal::insert([
            ['kode_matakuliah' => 'IF534001', 'nidn' => '1000000001', 'kelas' => 'A', 'hari' => 'Senin', 'jam' => '08.00-10.30', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF534002', 'nidn' => '1000000002', 'kelas' => 'A', 'hari' => 'Selasa', 'jam' => '10.30-12.00', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF534003', 'nidn' => '1000000003', 'kelas' => 'B', 'hari' => 'Rabu', 'jam' => '13.00-15.30', 'created_at' => now(), 'updated_at' => now()],
            ['kode_matakuliah' => 'IF534004', 'nidn' => '1000000002', 'kelas' => 'B', 'hari' => 'Kamis', 'jam' => '08.00-09.40', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Kr::insert([
            ['npm' => '2300000001', 'kode_matakuliah' => 'IF534001', 'created_at' => now(), 'updated_at' => now()],
            ['npm' => '2300000001', 'kode_matakuliah' => 'IF534002', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
