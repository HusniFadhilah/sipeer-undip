<?php

namespace Database\Seeders;

use App\Models\EmployerPosition;
use Illuminate\Database\Seeder;

class EmployerPositionSeeder extends Seeder
{
    public function run(): void
    {
        EmployerPosition::truncate();

        $positions = [
            'CEO/President/Managing Director',
            'COO/CFO/CTO/CIO/CMO',
            'Director/Partner/Vice President',
            'Senior Human Resources/Recruitment',
            'Other Human Resources/Recruitment',
            'Manager/Executive',
            'Consultant/Advisor',
            'Coordinator/Officer',
            'Analyst/Specialist',
            'Assistant/Administrator',
            'Other',
        ];

        foreach ($positions as $index => $name) {
            EmployerPosition::create([
                'name'       => $name,
                'category'   => null,
                'sort_order' => $index + 1,
                'is_active'  => true,
            ]);
        }
    }
}
