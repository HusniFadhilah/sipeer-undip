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
        User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@sipeer.undip.ac.id',
            'password' => Hash::make('=Secret1234'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Admin DRKKG',
            'username' => 'drkkg',
            'email' => 'drkkg@sipeer.undip.ac.id',
            'password' => Hash::make('=Secret1234'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $facultyAccounts = [
            'FH'    => 'fh',
            'FEB'   => 'feb',
            'FT'    => 'ft',
            'FK'    => 'fk',
            'FPP'   => 'fpp',
            'FIB'   => 'fib',
            'FISIP' => 'fisip',
            'FSM'   => 'fsm',
            'FKM'   => 'fkm',
            'FPIK'  => 'fpik',
            'FPSI'  => 'fpsi',
            'SPS'   => 'sps',
            'SV'    => 'sv',
            'PSDKU' => 'psdku',
        ];

        foreach ($facultyAccounts as $code => $username) {
            $faculty = Faculty::where('code', $code)->first();
            if (!$faculty) continue;

            User::create([
                'name' => $faculty->name,
                'username' => $username,
                'email' => $faculty->pic_email,
                'password' => Hash::make('=Secret1234'),
                'role' => 'faculty',
                'faculty_id' => $faculty->id,
                'is_active' => true,
            ]);
        }
    }
}
