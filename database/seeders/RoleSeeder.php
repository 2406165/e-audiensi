<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Pemohon',
            'TU',
            'Pimpinan',
            'Sekwan',
            'Kabag Umum',
            'Notulen Komisi'
        ];

        foreach ($roles as $role) {
            Role::create(['name' => $role]);
        }
    }
}