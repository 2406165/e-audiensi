<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Masyarakat Pemohon', 'email' => 'pemohon@mail.com', 'role' => 'Pemohon', 'nip' => null, 'jabatan' => null],
            ['name' => 'Staf Tata Usaha', 'email' => 'tu@mail.com', 'role' => 'TU', 'nip' => '198001012005011001', 'jabatan' => 'Kepala Subbagian Tata Usaha'],
            ['name' => 'Bapak Pimpinan', 'email' => 'pimpinan@mail.com', 'role' => 'Pimpinan', 'nip' => '197502022000031002', 'jabatan' => 'Ketua DPRD'],
            ['name' => 'Sekretaris Dewan', 'email' => 'sekwan@mail.com', 'role' => 'Sekwan', 'nip' => '197803032002121003', 'jabatan' => 'Sekretaris Dewan'],
            ['name' => 'Kepala Bagian Umum', 'email' => 'kabag@mail.com', 'role' => 'Kabag Umum', 'nip' => '198204042006041004', 'jabatan' => 'Kepala Bagian Umum'],
            ['name' => 'Staf Notulen Komisi', 'email' => 'notulen@mail.com', 'role' => 'Notulen Komisi', 'nip' => '199005052014022005', 'jabatan' => 'Staf Notulen'],
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make('password123'), // Default password
            ]);

            $user->assignRole($userData['role']);

            // Jika bukan Pemohon, maka buat data Pegawai Internal
            if ($userData['role'] !== 'Pemohon') {
                Pegawai::create([
                    'user_id' => $user->id,
                    'nip' => $userData['nip'],
                    'nama_lengkap' => $userData['name'],
                    'pangkat_golongan' => 'Penata, III/c', // Default seeder
                    'jabatan' => $userData['jabatan'],
                    'role' => $userData['role'],
                    'no_hp' => '081234567890',
                ]);
            } else {
                // Untuk pemohon, bisa di set NIK dummy
                $user->nik = '3205191710030001';
                $user->save();
            }
        }
    }
}
