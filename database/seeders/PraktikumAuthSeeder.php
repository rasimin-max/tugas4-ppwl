<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class PraktikumAuthSeeder extends Seeder
{
    public function run(): void
    {
        $reports = Permission::firstOrCreate(
            ['name' => 'reports.view'],
            ['label' => 'Lihat laporan pengumuman'],
        );

        foreach (['admin' => 'Administrator', 'staff' => 'Staff Akademik', 'user' => 'Mahasiswa'] as $name => $label) {
            $role = Role::firstOrCreate(
                ['name' => $name],
                ['label' => $label],
            );

            if ($name === 'admin' || $name === 'staff') {
                $role->permissions()->syncWithoutDetaching([$reports->id]);
            }

            if (app()->environment(['local', 'testing'])) {
                User::firstOrCreate(
                    ['email' => $name.'@example.test'],
                    [
                        'name' => $label,
                        'password' => 'password',
                        'role' => $name,
                    ],
                );
            }
        }
    }
}
