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

        foreach (['academic', 'employer'] as $type) {
            foreach ($subjects as $subject) {
                BroadSubject::updateOrCreate(
                    ['name' => $subject['name'], 'type' => $type],
                    ['sort_order' => $subject['sort_order'], 'is_active' => true]
                );
            }
        }
    }
}
