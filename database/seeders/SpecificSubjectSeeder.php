<?php

namespace Database\Seeders;

use App\Models\BroadSubject;
use App\Models\SpecificSubject;
use Illuminate\Database\Seeder;

class SpecificSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Arts & Humanities' => [
                'Archaeology', 'Architecture', 'Art & Design', 'Classical Studies',
                'Film & Media Studies', 'History', 'Languages & Literature', 'Music',
                'Philosophy', 'Religious Studies', 'Theatre & Performance',
            ],
            'Engineering & Technology' => [
                'Aerospace Engineering', 'Chemical Engineering', 'Civil Engineering',
                'Computer Science & IT', 'Electrical & Electronic Engineering',
                'Environmental Engineering', 'Industrial Engineering',
                'Materials Science', 'Mechanical Engineering', 'Software Engineering',
            ],
            'Life Sciences & Medicine' => [
                'Agriculture & Food Sciences', 'Anatomy & Physiology', 'Biochemistry',
                'Biology', 'Dentistry', 'Genetics', 'Medicine & Surgery',
                'Nursing & Midwifery', 'Pharmacology', 'Public Health', 'Veterinary Science',
            ],
            'Natural Sciences' => [
                'Astronomy & Astrophysics', 'Chemistry', 'Earth Sciences',
                'Environmental Sciences', 'Geography', 'Marine Sciences',
                'Mathematics', 'Meteorology', 'Physics', 'Statistics',
            ],
            'Social Sciences & Management' => [
                'Accounting & Finance', 'Business Administration', 'Communication Studies',
                'Economics', 'Education', 'International Relations', 'Law',
                'Management', 'Marketing', 'Political Science', 'Psychology',
                'Public Administration', 'Social Work', 'Sociology',
            ],
        ];

        foreach ($data as $broadName => $specifics) {
            $broad = BroadSubject::where('name', $broadName)->first();
            if (!$broad) continue;

            foreach ($specifics as $i => $name) {
                SpecificSubject::create([
                    'broad_subject_id' => $broad->id,
                    'name' => $name,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }
        }
    }
}
