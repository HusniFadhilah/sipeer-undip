<?php

namespace Database\Seeders;

use App\Models\SurveyLink;
use Illuminate\Database\Seeder;

class SurveyLinkSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            [
                'peer_type' => 'academic',
                'label'     => 'Default Academic Peer Survey',
            ],
            [
                'peer_type' => 'employer',
                'label'     => 'Default Employer Peer Survey',
            ],
        ];

        foreach ($defaults as $data) {
            $exists = SurveyLink::where('peer_type', $data['peer_type'])->exists();
            if (!$exists) {
                SurveyLink::create([
                    'peer_type' => $data['peer_type'],
                    'token'     => SurveyLink::generateToken(),
                    'label'     => $data['label'],
                    'is_active' => true,
                ]);
            }
        }
    }
}
