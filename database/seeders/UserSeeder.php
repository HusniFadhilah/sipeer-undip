<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@sipeer.undip.ac.id',
                'password' => Hash::make('=Secret1234'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['username' => 'drkkg'],
            [
                'name' => 'Admin DRKKG',
                'email' => 'drkkg@sipeer.undip.ac.id',
                'password' => Hash::make('=Secret1234'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $facultyAccounts = [
            'FH'    => ['username' => 'fh',    'email' => 'fh@undip.ac.id'],
            'FEB'   => ['username' => 'feb',   'email' => 'feb@undip.ac.id'],
            'FT'    => ['username' => 'ft',    'email' => 'humas@ft.undip.ac.id'],
            'FK'    => ['username' => 'fk',    'email' => 'dean@fk.undip.ac.id'],
            'FIB'   => ['username' => 'fib',   'email' => 'fib@undip.ac.id'],
            'FISIP' => ['username' => 'fisip', 'email' => 'fisip@undip.ac.id'],
            'FSM'   => ['username' => 'fsm',   'email' => 'fsm@undip.ac.id'],
            'FKM'   => ['username' => 'fkm',   'email' => 'publichealth@undip.ac.id'],
            'FPP'   => ['username' => 'fpp',   'email' => 'fpp@undip.ac.id'],
            'FPIK'  => ['username' => 'fpik',  'email' => 'fpik@undip.ac.id'],
            'FPSI'  => ['username' => 'fpsi',  'email' => 'psikologi@live.undip.ac.id'],
            'SPS'   => ['username' => 'sps',   'email' => 'sps@live.undip.ac.id'],
            'SV'    => ['username' => 'sv',    'email' => 'vokasi@live.undip.ac.id'],
        ];

        foreach ($facultyAccounts as $code => $account) {
            $faculty = Faculty::where('code', $code)->first();
            if (!$faculty) continue;

            User::updateOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $faculty->name,
                    'email' => $account['email'],
                    'password' => Hash::make('=Secret1234'),
                    'role' => 'faculty',
                    'faculty_id' => $faculty->id,
                    'is_active' => true,
                ]
            );
        }
    }
}
