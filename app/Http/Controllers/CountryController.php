<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function show($country)
    {
        // Validate country
        $validCountries = ['usa', 'canada', 'mexico'];
        
        if (!in_array(strtolower($country), $validCountries)) {
            abort(404);
        }

        $countryData = $this->getCountryData($country);

        return view('countries.' . strtolower($country), [
            'country' => $country,
            'data' => $countryData
        ]);
    }

    private function getCountryData($country)
    {
        $data = [
            'usa' => [
                'name' => 'United States of America',
                'name_fr' => 'États-Unis d\'Amérique',
                'capital' => 'Washington, D.C.',
                'population' => '331 million',
                'stadiums' => [
                    [
                        'name' => 'MetLife Stadium',
                        'location' => 'East Rutherford, New Jersey',
                        'capacity' => '82,500',
                        'description' => 'Home of the New York Giants and Jets, this state-of-the-art stadium will host several matches including the Final.'
                    ],
                    [
                        'name' => 'AT&T Stadium',
                        'location' => 'Arlington, Texas',
                        'capacity' => '80,000',
                        'description' => 'Known as "Jerry World", this iconic stadium features a retractable roof and will host key matches.'
                    ],
                    [
                        'name' => 'SoFi Stadium',
                        'location' => 'Inglewood, California',
                        'capacity' => '70,240',
                        'description' => 'The newest NFL stadium, featuring cutting-edge technology and design.'
                    ],
                    [
                        'name' => 'Hard Rock Stadium',
                        'location' => 'Miami Gardens, Florida',
                        'capacity' => '65,326',
                        'description' => 'Home of the Miami Dolphins, this stadium will host multiple group stage and knockout matches.'
                    ],
                    [
                        'name' => 'Gillette Stadium',
                        'location' => 'Foxborough, Massachusetts',
                        'capacity' => '65,878',
                        'description' => 'Home of the New England Patriots, located just outside Boston.'
                    ],
                    [
                        'name' => 'Arrowhead Stadium',
                        'location' => 'Kansas City, Missouri',
                        'capacity' => '76,416',
                        'description' => 'One of the loudest stadiums in the world, home of the Kansas City Chiefs.'
                    ],
                    [
                        'name' => 'Mercedes-Benz Stadium',
                        'location' => 'Atlanta, Georgia',
                        'capacity' => '71,000',
                        'description' => 'Home of the Atlanta Falcons, featuring a unique retractable roof design.'
                    ],
                    [
                        'name' => 'Lincoln Financial Field',
                        'location' => 'Philadelphia, Pennsylvania',
                        'capacity' => '69,796',
                        'description' => 'Home of the Philadelphia Eagles, known for its passionate fan base.'
                    ],
                    [
                        'name' => 'Lumen Field',
                        'location' => 'Seattle, Washington',
                        'capacity' => '68,740',
                        'description' => 'Home of the Seattle Seahawks, known for the "12th Man" atmosphere.'
                    ],
                    [
                        'name' => 'Levi\'s Stadium',
                        'location' => 'Santa Clara, California',
                        'capacity' => '68,500',
                        'description' => 'Home of the San Francisco 49ers, featuring sustainable design.'
                    ],
                    [
                        'name' => 'NRG Stadium',
                        'location' => 'Houston, Texas',
                        'capacity' => '72,220',
                        'description' => 'Home of the Houston Texans, featuring a retractable roof.'
                    ]
                ],
                'description' => 'The United States will host the majority of matches in the 2026 FIFA World Cup, with 11 world-class stadiums across the country. From the iconic MetLife Stadium in New York to the state-of-the-art SoFi Stadium in Los Angeles, fans will experience world-class facilities and passionate American sports culture.',
                'culture' => 'The United States offers diverse cultural experiences, from the bustling streets of New York City to the sunny beaches of California. American hospitality and the country\'s passion for sports make it an ideal host for the World Cup.',
                'transportation' => 'The USA has an extensive transportation network including major international airports, high-speed rail connections, and well-developed highway systems connecting all host cities.'
            ],
            'canada' => [
                'name' => 'Canada',
                'name_fr' => 'Canada',
                'capital' => 'Ottawa',
                'population' => '38 million',
                'stadiums' => [
                    [
                        'name' => 'BC Place',
                        'location' => 'Vancouver, British Columbia',
                        'capacity' => '54,500',
                        'description' => 'BC Place features a retractable roof and is home to the Vancouver Whitecaps. The stadium offers stunning views of the city and mountains.'
                    ],
                    [
                        'name' => 'Commonwealth Stadium',
                        'location' => 'Edmonton, Alberta',
                        'capacity' => '56,302',
                        'description' => 'One of Canada\'s largest outdoor stadiums, home to the Edmonton Elks. The stadium has hosted numerous international events.'
                    ]
                ],
                'description' => 'Canada will host matches in two beautiful cities: Vancouver and Edmonton. Known for its stunning natural beauty, friendly people, and multicultural society, Canada offers a unique World Cup experience. Vancouver provides a coastal Pacific experience, while Edmonton offers the heart of the Canadian prairies.',
                'culture' => 'Canada is celebrated for its diversity, with a rich blend of cultures from around the world. The country is known for its friendly and welcoming atmosphere, making it a perfect destination for international football fans.',
                'transportation' => 'Canada has excellent transportation infrastructure with major airports in Vancouver and Edmonton, efficient public transit systems, and well-maintained highways connecting cities.'
            ],
            'mexico' => [
                'name' => 'Mexico',
                'name_fr' => 'Mexique',
                'capital' => 'Mexico City',
                'population' => '126 million',
                'stadiums' => [
                    [
                        'name' => 'Estadio Azteca',
                        'location' => 'Mexico City',
                        'capacity' => '87,523',
                        'description' => 'One of the most iconic football stadiums in the world, Estadio Azteca is the only stadium to have hosted two World Cup finals (1970 and 1986). It\'s home to Club América and the Mexican national team.'
                    ],
                    [
                        'name' => 'Estadio BBVA',
                        'location' => 'Guadalajara, Jalisco',
                        'capacity' => '49,850',
                        'description' => 'A modern stadium home to C.F. Monterrey, featuring state-of-the-art facilities and a beautiful mountain backdrop.'
                    ],
                    [
                        'name' => 'Estadio Akron',
                        'location' => 'Zapopan, Jalisco',
                        'capacity' => '48,071',
                        'description' => 'Home to C.D. Guadalajara (Chivas), one of Mexico\'s most popular clubs. The stadium offers excellent views and modern amenities.'
                    ]
                ],
                'description' => 'Mexico brings its rich football heritage to the 2026 World Cup, hosting matches in three iconic stadiums. Estadio Azteca in Mexico City is legendary, having hosted two previous World Cup finals. Mexico\'s passion for football, vibrant culture, and warm hospitality make it an unforgettable destination for fans.',
                'culture' => 'Mexico is renowned for its rich cultural heritage, delicious cuisine, colorful traditions, and passionate football culture. The country\'s love for the beautiful game is evident in every match, creating an electric atmosphere.',
                'transportation' => 'Mexico has well-developed transportation networks with major international airports in Mexico City and Guadalajara, extensive bus systems, and modern metro networks in major cities.'
            ]
        ];

        return $data[strtolower($country)] ?? [];
    }
}

