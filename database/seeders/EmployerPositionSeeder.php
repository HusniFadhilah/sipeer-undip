<?php

namespace Database\Seeders;

use App\Models\EmployerPosition;
use Illuminate\Database\Seeder;

class EmployerPositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['Chief Executive Officer', 'Executive Leadership'],
            ['President Director', 'Executive Leadership'],
            ['Managing Director', 'Executive Leadership'],
            ['Executive Director', 'Executive Leadership'],
            ['Director', 'Executive Leadership'],
            ['General Manager', 'Executive Leadership'],
            ['Vice President', 'Executive Leadership'],
            ['Country Manager', 'Executive Leadership'],
            ['Regional Manager', 'Executive Leadership'],
            ['Branch Manager', 'Executive Leadership'],

            ['Chief Human Resources Officer', 'Human Resources'],
            ['Human Resources Director', 'Human Resources'],
            ['Head of Human Resources', 'Human Resources'],
            ['Human Resources Manager', 'Human Resources'],
            ['People and Culture Director', 'Human Resources'],
            ['People and Culture Manager', 'Human Resources'],
            ['Talent Acquisition Director', 'Human Resources'],
            ['Talent Acquisition Manager', 'Human Resources'],
            ['Recruitment Manager', 'Human Resources'],
            ['Recruiter', 'Human Resources'],
            ['Graduate Recruitment Manager', 'Human Resources'],
            ['Campus Recruitment Manager', 'Human Resources'],
            ['Learning and Development Manager', 'Human Resources'],
            ['Organization Development Manager', 'Human Resources'],

            ['Chief Operating Officer', 'Functional Leadership'],
            ['Chief Financial Officer', 'Functional Leadership'],
            ['Chief Technology Officer', 'Functional Leadership'],
            ['Chief Information Officer', 'Functional Leadership'],
            ['Chief Marketing Officer', 'Functional Leadership'],
            ['Chief Strategy Officer', 'Functional Leadership'],
            ['Chief Sustainability Officer', 'Functional Leadership'],
            ['Operations Director', 'Functional Leadership'],
            ['Finance Director', 'Functional Leadership'],
            ['Technology Director', 'Functional Leadership'],
            ['Marketing Director', 'Functional Leadership'],
            ['Strategy Director', 'Functional Leadership'],
            ['Product Director', 'Functional Leadership'],
            ['Engineering Director', 'Functional Leadership'],
            ['Research and Development Director', 'Functional Leadership'],
            ['Legal Director', 'Functional Leadership'],
            ['Public Affairs Director', 'Functional Leadership'],
            ['Corporate Communications Director', 'Functional Leadership'],

            ['Department Head', 'Business Unit Leadership'],
            ['Division Head', 'Business Unit Leadership'],
            ['Business Unit Head', 'Business Unit Leadership'],
            ['Program Manager', 'Business Unit Leadership'],
            ['Project Manager', 'Business Unit Leadership'],
            ['Operations Manager', 'Business Unit Leadership'],
            ['Finance Manager', 'Business Unit Leadership'],
            ['Marketing Manager', 'Business Unit Leadership'],
            ['Product Manager', 'Business Unit Leadership'],
            ['Engineering Manager', 'Business Unit Leadership'],
            ['Research and Development Manager', 'Business Unit Leadership'],
            ['Quality Assurance Manager', 'Business Unit Leadership'],
            ['Supply Chain Manager', 'Business Unit Leadership'],
            ['Business Development Manager', 'Business Unit Leadership'],
            ['Partnership Manager', 'Business Unit Leadership'],

            ['Senior Partner', 'Professional Services'],
            ['Partner', 'Professional Services'],
            ['Principal Consultant', 'Professional Services'],
            ['Senior Consultant', 'Professional Services'],
            ['Consultant', 'Professional Services'],
            ['Senior Analyst', 'Professional Services'],
            ['Analyst', 'Professional Services'],
        ];

        foreach ($positions as $index => [$name, $category]) {
            EmployerPosition::updateOrCreate(
                ['name' => $name],
                [
                    'category' => $category,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
