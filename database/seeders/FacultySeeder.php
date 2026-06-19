<?php

namespace Database\Seeders;

use App\Models\Faculty;
use Illuminate\Database\Seeder;

class FacultySeeder extends Seeder
{
    public function run(): void
    {
        $faculties = [
            ['code' => 'FH',    'name' => 'Fakultas Hukum',                                              'pic_email' => 'fh@undip.ac.id'],
            ['code' => 'FEB',   'name' => 'Fakultas Ekonomika dan Bisnis',                               'pic_email' => 'feb@undip.ac.id'],
            ['code' => 'FT',    'name' => 'Fakultas Teknik',                                             'pic_email' => 'humas@ft.undip.ac.id'],
            ['code' => 'FK',    'name' => 'Fakultas Kedokteran',                                         'pic_email' => 'dean@fk.undip.ac.id'],
            ['code' => 'FPP',   'name' => 'Fakultas Peternakan dan Pertanian',                           'pic_email' => 'fpp@undip.ac.id'],
            ['code' => 'FIB',   'name' => 'Fakultas Ilmu Budaya',                                        'pic_email' => 'fib@undip.ac.id'],
            ['code' => 'FISIP', 'name' => 'Fakultas Ilmu Sosial dan Ilmu Politik',                       'pic_email' => 'fisip@undip.ac.id'],
            ['code' => 'FSM',   'name' => 'Fakultas Sains dan Matematika',                               'pic_email' => 'fsm@undip.ac.id'],
            ['code' => 'FKM',   'name' => 'Fakultas Kesehatan Masyarakat',                               'pic_email' => 'publichealth@undip.ac.id'],
            ['code' => 'FPIK',  'name' => 'Fakultas Perikanan dan Ilmu Kelautan',                        'pic_email' => 'fpik@undip.ac.id'],
            ['code' => 'FPSI',  'name' => 'Fakultas Psikologi',                                          'pic_email' => 'psikologi@live.undip.ac.id'],
            ['code' => 'SPS',   'name' => 'Sekolah Pasca Sarjana',                                       'pic_email' => 'sps@live.undip.ac.id'],
            ['code' => 'SV',    'name' => 'Sekolah Vokasi',                                              'pic_email' => 'vokasi@live.undip.ac.id'],
        ];

        foreach ($faculties as $faculty) {
            Faculty::updateOrCreate(
                ['code' => $faculty['code']],
                array_merge($faculty, ['is_active' => true])
            );
        }
    }
}
