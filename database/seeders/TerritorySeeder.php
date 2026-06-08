<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Territory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TerritorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Indonesia' => $this->indonesiaRegencies(),
            'Afghanistan' => ['Kabul', 'Kandahar', 'Herat', 'Mazar-i-Sharif', 'Balkh'],
            'Albania' => ['Tirana', 'Durres', 'Vlore', 'Shkoder'],
            'Algeria' => ['Algiers', 'Oran', 'Constantine', 'Annaba'],
            'Andorra' => ['Andorra la Vella', 'Escaldes-Engordany'],
            'Angola' => ['Luanda', 'Benguela', 'Huambo', 'Lobito'],
            'Argentina' => ['Buenos Aires', 'Cordoba', 'Rosario', 'Mendoza', 'La Plata'],
            'Armenia' => ['Yerevan', 'Gyumri', 'Vanadzor'],
            'Australia' => [
                'Australian Capital Territory', 'New South Wales', 'Northern Territory',
                'Queensland', 'South Australia', 'Tasmania', 'Victoria', 'Western Australia',
                'Sydney', 'Melbourne', 'Brisbane', 'Perth', 'Adelaide',
            ],
            'Austria' => ['Vienna', 'Graz', 'Innsbruck', 'Salzburg', 'Linz'],
            'Azerbaijan' => ['Baku', 'Ganja', 'Sumgait'],
            'Bahrain' => ['Manama', 'Muharraq', 'Riffa'],
            'Bangladesh' => ['Dhaka', 'Chittagong', 'Khulna', 'Rajshahi', 'Sylhet'],
            'Belarus' => ['Minsk', 'Gomel', 'Mogilev', 'Vitebsk'],
            'Belgium' => ['Brussels', 'Ghent', 'Leuven', 'Antwerp', 'Liege'],
            'Bolivia' => ['La Paz', 'Sucre', 'Santa Cruz', 'Cochabamba'],
            'Bosnia and Herzegovina' => ['Sarajevo', 'Banja Luka', 'Mostar', 'Tuzla'],
            'Brazil' => ['Sao Paulo', 'Rio de Janeiro', 'Brasilia', 'Belo Horizonte', 'Curitiba'],
            'Brunei' => ['Bandar Seri Begawan', 'Kuala Belait', 'Tutong'],
            'Bulgaria' => ['Sofia', 'Plovdiv', 'Varna', 'Burgas'],
            'Cambodia' => ['Phnom Penh', 'Siem Reap', 'Battambang', 'Sihanoukville'],
            'Cameroon' => ['Yaounde', 'Douala', 'Bamenda', 'Bafoussam'],
            'Canada' => ['Toronto', 'Vancouver', 'Montreal', 'Ottawa', 'Calgary', 'Quebec City'],
            'Chile' => ['Santiago', 'Valparaiso', 'Concepcion', 'Antofagasta'],
            'China' => [
                'Beijing', 'Shanghai', 'Tianjin', 'Chongqing', 'Guangdong', 'Zhejiang',
                'Jiangsu', 'Sichuan', 'Hubei', 'Shaanxi', 'Hangzhou', 'Guangzhou',
                'Shenzhen', 'Wuhan', 'Chengdu', 'Nanjing', 'Xi\'an',
            ],
            'Colombia' => ['Bogota', 'Medellin', 'Cali', 'Barranquilla', 'Cartagena'],
            'Croatia' => ['Zagreb', 'Split', 'Rijeka', 'Osijek'],
            'Cuba' => ['Havana', 'Santiago de Cuba', 'Camaguey'],
            'Czech Republic' => ['Prague', 'Brno', 'Ostrava', 'Plzen'],
            'Denmark' => ['Copenhagen', 'Lyngby', 'Aarhus', 'Odense', 'Aalborg'],
            'Ecuador' => ['Quito', 'Guayaquil', 'Cuenca', 'Manta'],
            'Egypt' => ['Cairo', 'Alexandria', 'Giza', 'Mansoura'],
            'Ethiopia' => ['Addis Ababa', 'Dire Dawa', 'Bahir Dar', 'Mekelle'],
            'Finland' => ['Helsinki', 'Espoo', 'Tampere', 'Turku', 'Oulu'],
            'France' => ['Paris', 'Lyon', 'Marseille', 'Bordeaux', 'Toulouse', 'Lille', 'Nice'],
            'Georgia' => ['Tbilisi', 'Batumi', 'Kutaisi'],
            'Germany' => [
                'Berlin', 'Munich', 'Aachen', 'Stuttgart', 'Frankfurt', 'Hamburg',
                'Cologne', 'Dresden', 'Leipzig', 'Bonn', 'Heidelberg',
            ],
            'Ghana' => ['Accra', 'Kumasi', 'Tamale', 'Cape Coast'],
            'Greece' => ['Athens', 'Thessaloniki', 'Patras', 'Heraklion'],
            'Hong Kong' => ['Hong Kong', 'Kowloon', 'New Territories'],
            'Hungary' => ['Budapest', 'Debrecen', 'Szeged', 'Pecs'],
            'India' => [
                'Delhi', 'Mumbai', 'Bangalore', 'Chennai', 'Hyderabad', 'Pune',
                'Kolkata', 'Ahmedabad', 'Jaipur', 'Kerala', 'Tamil Nadu', 'Karnataka',
                'Maharashtra', 'Gujarat', 'Uttar Pradesh',
            ],
            'Iran' => ['Tehran', 'Mashhad', 'Isfahan', 'Shiraz', 'Tabriz'],
            'Iraq' => ['Baghdad', 'Basra', 'Erbil', 'Mosul'],
            'Ireland' => ['Dublin', 'Cork', 'Galway', 'Limerick'],
            'Israel' => ['Tel Aviv', 'Jerusalem', 'Haifa', 'Beersheba'],
            'Italy' => ['Rome', 'Milan', 'Bologna', 'Turin', 'Naples', 'Florence', 'Pisa'],
            'Japan' => [
                'Tokyo', 'Osaka', 'Kyoto', 'Yokohama', 'Sapporo', 'Nagoya',
                'Fukuoka', 'Kobe', 'Hiroshima', 'Sendai', 'Tsukuba', 'Nara',
            ],
            'Jordan' => ['Amman', 'Irbid', 'Zarqa', 'Aqaba'],
            'Kazakhstan' => ['Astana', 'Almaty', 'Shymkent', 'Karaganda'],
            'Kenya' => ['Nairobi', 'Mombasa', 'Kisumu', 'Nakuru'],
            'Kuwait' => ['Kuwait City', 'Hawalli', 'Salmiya'],
            'Laos' => ['Vientiane', 'Luang Prabang', 'Pakse'],
            'Lebanon' => ['Beirut', 'Tripoli', 'Sidon'],
            'Libya' => ['Tripoli', 'Benghazi', 'Misrata'],
            'Malaysia' => [
                'Kuala Lumpur', 'Selangor', 'Penang', 'Johor', 'Bangi', 'Cyberjaya',
                'Shah Alam', 'Petaling Jaya', 'Kota Kinabalu', 'Kuching', 'Melaka',
                'Perak', 'Pahang', 'Kelantan', 'Terengganu', 'Sarawak', 'Sabah',
            ],
            'Mexico' => ['Mexico City', 'Guadalajara', 'Monterrey', 'Puebla'],
            'Morocco' => ['Rabat', 'Casablanca', 'Marrakesh', 'Fes'],
            'Myanmar' => ['Yangon', 'Mandalay', 'Naypyidaw'],
            'Nepal' => ['Kathmandu', 'Pokhara', 'Lalitpur'],
            'Netherlands' => ['Amsterdam', 'The Hague', 'Wageningen', 'Delft', 'Utrecht', 'Rotterdam', 'Eindhoven'],
            'New Zealand' => ['Auckland', 'Wellington', 'Christchurch', 'Dunedin'],
            'Nigeria' => ['Lagos', 'Abuja', 'Ibadan', 'Kano'],
            'North Korea' => ['Pyongyang', 'Kaesong', 'Nampo'],
            'Norway' => ['Oslo', 'Bergen', 'Trondheim', 'Stavanger'],
            'Oman' => ['Muscat', 'Salalah', 'Sohar'],
            'Pakistan' => ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad'],
            'Peru' => ['Lima', 'Arequipa', 'Cusco', 'Trujillo'],
            'Philippines' => ['Manila', 'Quezon City', 'Cebu', 'Davao', 'Makati'],
            'Poland' => ['Warsaw', 'Krakow', 'Wroclaw', 'Gdansk', 'Poznan'],
            'Portugal' => ['Lisbon', 'Porto', 'Coimbra', 'Braga'],
            'Qatar' => ['Doha', 'Al Rayyan', 'Al Wakrah'],
            'Romania' => ['Bucharest', 'Cluj-Napoca', 'Iasi', 'Timisoara'],
            'Russia' => ['Moscow', 'Saint Petersburg', 'Novosibirsk', 'Kazan'],
            'Saudi Arabia' => ['Riyadh', 'Dhahran', 'Jeddah', 'Dammam', 'Mecca', 'Medina'],
            'Serbia' => ['Belgrade', 'Novi Sad', 'Nis'],
            'Singapore' => ['Singapore'],
            'South Africa' => ['Johannesburg', 'Cape Town', 'Durban', 'Pretoria'],
            'South Korea' => ['Seoul', 'Busan', 'Suwon', 'Daejeon', 'Incheon', 'Daegu', 'Gwangju'],
            'Spain' => ['Madrid', 'Barcelona', 'Valencia', 'Seville', 'Granada', 'Bilbao'],
            'Sri Lanka' => ['Colombo', 'Kandy', 'Galle', 'Jaffna'],
            'Sudan' => ['Khartoum', 'Omdurman', 'Port Sudan'],
            'Sweden' => ['Stockholm', 'Uppsala', 'Gothenburg', 'Lund', 'Malmo'],
            'Switzerland' => ['Zurich', 'Geneva', 'Basel', 'Lausanne', 'Bern'],
            'Syria' => ['Damascus', 'Aleppo', 'Homs', 'Latakia'],
            'Taiwan' => ['Taipei', 'Keelung', 'Taichung', 'Tainan', 'Kaohsiung', 'Hsinchu'],
            'Thailand' => ['Bangkok', 'Chiang Mai', 'Pattaya', 'Phuket', 'Khon Kaen'],
            'Tunisia' => ['Tunis', 'Sfax', 'Sousse'],
            'Turkey' => ['Istanbul', 'Ankara', 'Izmir', 'Bursa'],
            'Ukraine' => ['Kyiv', 'Kharkiv', 'Lviv', 'Odesa'],
            'United Arab Emirates' => ['Dubai', 'Abu Dhabi', 'Sharjah', 'Ajman', 'Al Ain'],
            'United Kingdom' => [
                'London', 'Oxford', 'Cambridge', 'Edinburgh', 'Manchester',
                'Birmingham', 'Leeds', 'Glasgow', 'Liverpool', 'Bristol',
                'Nottingham', 'Sheffield',
            ],
            'United States' => [
                'Alabama', 'Alaska', 'Arizona', 'Arkansas', 'California', 'Colorado',
                'Connecticut', 'Delaware', 'Florida', 'Georgia', 'Hawaii', 'Idaho',
                'Illinois', 'Indiana', 'Iowa', 'Kansas', 'Kentucky', 'Louisiana',
                'Maine', 'Maryland', 'Massachusetts', 'Michigan', 'Minnesota',
                'Mississippi', 'Missouri', 'Montana', 'Nebraska', 'Nevada',
                'New Hampshire', 'New Jersey', 'New Mexico', 'New York',
                'North Carolina', 'North Dakota', 'Ohio', 'Oklahoma', 'Oregon',
                'Pennsylvania', 'Rhode Island', 'South Carolina', 'South Dakota',
                'Tennessee', 'Texas', 'Utah', 'Vermont', 'Virginia', 'Washington',
                'Washington D.C.', 'West Virginia', 'Wisconsin', 'Wyoming',
            ],
            'Uzbekistan' => ['Tashkent', 'Samarkand', 'Bukhara'],
            'Venezuela' => ['Caracas', 'Maracaibo', 'Valencia'],
            'Vietnam' => ['Hanoi', 'Ho Chi Minh City', 'Can Tho', 'Da Nang', 'Hue'],
            'Yemen' => ['Sanaa', 'Aden', 'Taiz'],
            'Zimbabwe' => ['Harare', 'Bulawayo', 'Mutare'],
        ];

        foreach ($data as $countryName => $territories) {
            $country = Country::where('name', $countryName)->first();

            if (!$country) {
                continue;
            }

            $territories = array_values(array_unique($territories));

            if ($countryName === 'Indonesia') {
                Territory::where('country_id', $country->id)
                    ->whereNotIn('name', $territories)
                    ->update(['is_active' => false]);
            }

            foreach ($territories as $territory) {
                Territory::updateOrCreate(
                    ['name' => $territory, 'country_id' => $country->id],
                    ['is_active' => true]
                );
            }
        }
    }

    private function indonesiaRegencies(): array
    {
        $path = database_path('data/indonesia-regencies.json');

        if (!file_exists($path)) {
            return [];
        }

        $rows = json_decode(file_get_contents($path), true);

        return collect($rows)
            ->pluck('name')
            ->filter()
            ->map(fn($name) => Str::of($name)->lower()->title()->toString())
            ->values()
            ->all();
    }
}
