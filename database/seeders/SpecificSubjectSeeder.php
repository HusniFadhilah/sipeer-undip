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
                'Archaeology',
                'Architecture & Built Environment',
                'Art & Design',
                'Classics & Ancient History',
                'Cultural Studies',
                'Drama; Dance & Performing Arts',
                'English Language & Literature',
                'European Studies',
                'History',
                'History of: Art; Architecture; Design',
                'Linguistics',
                'Modern Languages',
                'Music',
                'Philosophy',
                'Theology; Divinity & Religious Studies',
            ],

            'Engineering & Technology' => [
                'Computer Science',
                'Engineering - Aeronautical & Aerospace',
                'Engineering - Chemical',
                'Engineering - Civil & Structural',
                'Engineering - Electrical & Electronic',
                'Engineering - Other',
                'Engineering - Mechanical & Manufacturing',
                'Engineering - Mineral & Mining',
            ],

            'Life Sciences & Medicine' => [
                'Agriculture & Forestry',
                'Anatomy & Physiology',
                'Biological Sciences',
                'Dentistry',
                'Medicine Computer Science',
                'Nursing',
                'Pharmacology',
                'Pharmacy',
                'Psychology',
                'Veterinary Science',
            ],

            'Natural Sciences' => [
                'Astronomy',
                'Chemistry',
                'Earth Sciences',
                'Environmental Sciences',
                'Geography',
                'Marine Sciences',
                'Materials Science',
                'Mathematics',
                'Physics',
            ],

            'Social Sciences & Management' => [
                'Accounting & Finance',
                'Anthropology',
                'Business & Management Studies',
                'Communication & Media Studies',
                'Development Studies',
                'Economics & Econometrics',
                'Education',
                'Hospitality & Leisure Management',
                'Law',
                'Library & Information Management',
                'Marketing',
                'Politics & International Studies',
                'Social Policy & Administration',
                'Social Work',
                'Sociology',
                'Sports-related Subjects',
                'Statistics & Operational Research',
            ],
        ];

        foreach (['academic', 'employer'] as $type) {
            foreach ($data as $broadName => $specifics) {
                $broad = BroadSubject::where('name', $broadName)->where('type', $type)->first();
                if (!$broad) continue;

                foreach ($specifics as $i => $name) {
                    SpecificSubject::updateOrCreate(
                        ['broad_subject_id' => $broad->id, 'name' => $name],
                        ['sort_order' => $i + 1, 'is_active' => true]
                    );
                }
            }
        }
    }
}
