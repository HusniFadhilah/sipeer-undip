<?php

namespace Database\Seeders;

use App\Models\ImportColumnSetting;
use Illuminate\Database\Seeder;

class ImportColumnSettingSeeder extends Seeder
{
    public function run(): void
    {
        ImportColumnSetting::seedDefaults();
    }
}
