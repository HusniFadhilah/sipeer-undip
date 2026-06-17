<?php

namespace Database\Seeders;

use App\Models\EmployerIndustry;
use Illuminate\Database\Seeder;

class EmployerIndustrySeeder extends Seeder
{
    public function run(): void
    {
        EmployerIndustry::truncate();

        $industries = [
            'Agriculture/Fishing/Forestry',
            'Construction/Real Estate',
            'Consulting/Professional Service',
            'Consumer Goods',
            'Defence/Security/Rescue',
            'Education',
            'Engineering',
            'Entertainment/Leisure',
            'Finance/Banking',
            'Government/Public Sector',
            'Health/Medical',
            'Hospitality/Travel/Tourism',
            'HR/Recruitment/Training',
            'Law',
            'Logistics/Transportation',
            'Manufacturing',
            'Media/Advertising',
            'Metals/Mining',
            'Non-profit/Charity',
            'Oil & Gas',
            'Pharma/Biotech',
            'R&D/Science',
            'Renewable Energy',
            'Retail/Wholesale',
            'Technology',
            'Telecoms',
            'Utilities',
            'Other',
        ];

        foreach ($industries as $index => $name) {
            EmployerIndustry::create([
                'name'       => $name,
                'sort_order' => $index + 1,
                'is_active'  => true,
            ]);
        }
    }
}
