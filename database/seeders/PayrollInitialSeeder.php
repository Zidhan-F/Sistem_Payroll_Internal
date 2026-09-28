<?php

namespace Database\Seeders;

use App\Models\UserModel;
use App\Models\ClientModel;
use Illuminate\Database\Seeder;

class PayrollInitialSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Initial Admin User
        UserModel::updateOrCreate(
            ['username' => 'admin'],
            [
                'email'     => 'admin@payroll.internal',
                'password'  => 'admin123',
                'role'      => 'admin',
                'full_name' => 'Administrator',
                'is_active' => 1,
            ]
        );

        // 2. Default Internal Client
        ClientModel::updateOrCreate(
            ['id' => 1],
            [
                'no_klien' => 'CLI-001',
                'nama'     => 'Perusahaan Internal',
                'sektor'   => 'Internal',
                'status'   => 'Aktif',
            ]
        );
    }
}
