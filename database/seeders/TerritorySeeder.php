<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Territory;
use Illuminate\Database\Seeder;

class TerritorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Indonesia' => [
                'Jakarta', 'Bandung', 'Semarang', 'Surabaya', 'Yogyakarta', 'Medan',
                'Makassar', 'Bali', 'Malang', 'Batam', 'Padang', 'Pekanbaru',
                'Palembang', 'Banjarmasin', 'Balikpapan', 'Samarinda', 'Manado',
                'Denpasar', 'Mataram', 'Kupang', 'Ambon', 'Jayapura', 'Pontianak',
                'Cilegon', 'Bogor', 'Bekasi', 'Depok', 'Tangerang', 'Solo',
                'Magelang', 'Purwokerto', 'Cirebon', 'Tegal', 'Kudus', 'Jember',
                'Kediri', 'Madiun', 'Blitar', 'Mojokerto', 'Probolinggo',
            ],
            'Japan' => [
                'Tokyo', 'Osaka', 'Kyoto', 'Yokohama', 'Sapporo', 'Nagoya',
                'Fukuoka', 'Kobe', 'Hiroshima', 'Sendai',
            ],
            'United Kingdom' => [
                'London', 'Oxford', 'Cambridge', 'Edinburgh', 'Manchester',
                'Birmingham', 'Leeds', 'Glasgow', 'Liverpool', 'Bristol',
            ],
            'China' => [
                'Beijing', 'Shanghai', 'Hangzhou', 'Guangzhou', 'Shenzhen',
                'Wuhan', 'Chengdu', 'Nanjing', 'Xi\'an', 'Tianjin',
            ],
            'Malaysia' => [
                'Kuala Lumpur', 'Penang', 'Johor', 'Bangi', 'Cyberjaya',
                'Shah Alam', 'Petaling Jaya', 'Kota Kinabalu', 'Kuching',
            ],
            'Singapore' => ['Singapore'],
            'India' => [
                'Delhi', 'Mumbai', 'Bangalore', 'Chennai', 'Hyderabad',
                'Pune', 'Kolkata', 'Ahmedabad', 'Jaipur',
            ],
            'France' => ['Paris', 'Lyon', 'Marseille', 'Bordeaux', 'Toulouse'],
            'Germany' => [
                'Berlin', 'Munich', 'Aachen', 'Stuttgart', 'Frankfurt',
                'Hamburg', 'Cologne', 'Dresden', 'Leipzig', 'Bonn',
            ],
            'Netherlands' => ['Amsterdam', 'The Hague', 'Wageningen', 'Delft', 'Utrecht', 'Rotterdam'],
            'Denmark' => ['Copenhagen', 'Lyngby', 'Aarhus'],
            'Belgium' => ['Brussels', 'Ghent', 'Leuven'],
            'Austria' => ['Vienna', 'Graz', 'Innsbruck'],
            'Switzerland' => ['Zurich', 'Geneva', 'Basel', 'Lausanne'],
            'Sweden' => ['Stockholm', 'Uppsala', 'Gothenburg'],
            'Norway' => ['Oslo', 'Bergen', 'Trondheim'],
            'Finland' => ['Helsinki', 'Espoo', 'Tampere'],
            'Italy' => ['Rome', 'Milan', 'Bologna', 'Turin', 'Naples'],
            'Spain' => ['Madrid', 'Barcelona', 'Valencia', 'Seville'],
            'Portugal' => ['Lisbon', 'Porto'],
            'Czech Republic' => ['Prague', 'Brno'],
            'Hungary' => ['Budapest'],
            'Romania' => ['Bucharest'],
            'Greece' => ['Athens', 'Thessaloniki'],
            'Poland' => ['Warsaw', 'Krakow', 'Wroclaw'],
            'South Korea' => ['Seoul', 'Busan', 'Suwon', 'Daejeon', 'Incheon'],
            'Australia' => ['Sydney', 'Melbourne', 'Brisbane', 'Perth', 'Adelaide'],
            'United Arab Emirates' => ['Dubai', 'Abu Dhabi', 'Sharjah'],
            'Saudi Arabia' => ['Riyadh', 'Dhahran', 'Jeddah', 'Dammam'],
            'Qatar' => ['Doha'],
            'Kuwait' => ['Kuwait City'],
            'Lebanon' => ['Beirut'],
            'Jordan' => ['Amman'],
            'Israel' => ['Tel Aviv', 'Jerusalem', 'Haifa'],
            'Taiwan' => ['Taipei', 'Keelung', 'Taichung'],
            'Hong Kong' => ['Hong Kong'],
            'Vietnam' => ['Hanoi', 'Ho Chi Minh City', 'Can Tho', 'Da Nang'],
            'Thailand' => ['Bangkok', 'Chiang Mai', 'Pattaya'],
            'Philippines' => ['Manila', 'Quezon City', 'Cebu'],
            'Bangladesh' => ['Dhaka', 'Chittagong'],
            'Pakistan' => ['Karachi', 'Lahore', 'Islamabad'],
            'Brazil' => ['São Paulo', 'Rio de Janeiro', 'Brasília'],
            'Argentina' => ['Buenos Aires', 'Córdoba'],
            'Nigeria' => ['Lagos', 'Abuja'],
            'Kenya' => ['Nairobi', 'Mombasa'],
            'Egypt' => ['Cairo', 'Alexandria'],
            'South Africa' => ['Johannesburg', 'Cape Town', 'Durban'],
            'United States' => [
                'Massachusetts', 'California', 'New York', 'Texas',
                'Washington D.C.', 'Illinois', 'Florida', 'Ohio',
                'Michigan', 'Pennsylvania', 'Georgia', 'Virginia',
            ],
            'Canada' => ['Toronto', 'Vancouver', 'Montreal', 'Ottawa'],
        ];

        foreach ($data as $countryName => $cities) {
            $country = Country::where('name', $countryName)->first();
            $countryId = $country?->id;

            foreach ($cities as $city) {
                Territory::firstOrCreate(
                    ['name' => $city, 'country_id' => $countryId],
                    ['is_active' => true]
                );
            }
        }
    }
}
