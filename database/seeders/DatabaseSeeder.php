<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            FacultySeeder::class,
            BroadSubjectSeeder::class,
            SpecificSubjectSeeder::class,
            ImportColumnSettingSeeder::class,
            EmployerPositionSeeder::class,
            EmployerIndustrySeeder::class,
            AcademicJobTitleSeeder::class,
            UserSeeder::class,
            PeerRecordSeeder::class,
            CountrySeeder::class,
            TerritorySeeder::class,
            SurveyLinkSeeder::class,
        ]);
    }
}
