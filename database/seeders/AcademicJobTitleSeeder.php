<?php

namespace Database\Seeders;

use App\Models\AcademicJobTitle;
use Illuminate\Database\Seeder;

class AcademicJobTitleSeeder extends Seeder
{
    public function run(): void
    {
        AcademicJobTitle::truncate();

        $titles = [
            'President/Vice-Chancellor',
            'Vice-President/Deputy Vice-Chancellor',
            'Senior Administrator',
            'Head of Department',
            'Professor/Associate Professor',
            'Assistant Professor',
            'Senior Lecturer',
            'Lecturer',
            'Research Specialist',
            'Administrator/Functional Manager',
            'Research Assistant',
            'Teaching Assistant',
            'Admissions Officer',
            'Librarian/Library Assistant',
            'Other',
        ];

        foreach ($titles as $index => $name) {
            AcademicJobTitle::create([
                'name'       => $name,
                'sort_order' => $index + 1,
                'is_active'  => true,
            ]);
        }
    }
}
