<?php

namespace Database\Seeders;

use App\Models\BroadSubject;
use Illuminate\Database\Seeder;

class BroadSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'Arts & Humanities',           'sort_order' => 1],
            ['name' => 'Engineering & Technology',    'sort_order' => 2],
            ['name' => 'Life Sciences & Medicine',    'sort_order' => 3],
            ['name' => 'Natural Sciences',            'sort_order' => 4],
            ['name' => 'Social Sciences & Management','sort_order' => 5],
        ];

        foreach ($subjects as $subject) {
            BroadSubject::create(array_merge($subject, ['is_active' => true]));
        }
    }
}
