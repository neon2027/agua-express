<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            // Source: Waze listing — Rizal St, Legazpi City
            [
                'name' => 'Aquawell Water Refilling Station',
                'municipality' => 'Legazpi City',
                'address' => 'Rizal Street, Legazpi City, Albay',
                'latitude' => 13.14376,
                'longitude' => 123.75273,
                'phone' => '+63 918 452 5450',
                'email' => 'legazpi@aguaexpress.ph',
                'is_active' => true,
            ],
            // Source: GlobalLinker listing — Purok 1, Tagas, Daraga
            [
                'name' => "Lillie's Water Refilling Station",
                'municipality' => 'Daraga',
                'address' => 'Purok 1, Tagas, Daraga, Albay',
                'latitude' => 13.15663,
                'longitude' => 123.72587,
                'phone' => null,
                'email' => 'daraga@aguaexpress.ph',
                'is_active' => true,
            ],
            // Source: Facebook page — Zone 4 Sumlang, Camalig
            [
                'name' => 'JMS Water Refilling Station',
                'municipality' => 'Camalig',
                'address' => 'Zone 4, Sumlang, Camalig, Albay',
                'latitude' => 13.18157,
                'longitude' => 123.65527,
                'phone' => null,
                'email' => 'camalig@aguaexpress.ph',
                'is_active' => true,
            ],
            // Source: Waze listing — 577 Purok 6, Guinobatan (Place ID: ChIJJdhO0eYJoTMRSouo0z3nWl0)
            [
                'name' => 'Morningdew Water Refilling Station',
                'municipality' => 'Guinobatan',
                'address' => '577 Purok 6, Guinobatan, Albay',
                'latitude' => 13.19046,
                'longitude' => 123.59995,
                'phone' => '+63 917 306 4039',
                'email' => 'guinobatan@aguaexpress.ph',
                'is_active' => true,
            ],
            // Source: Waze listing (Place ID: ChIJ8XNswzYJoTMRZvHwn35PFno)
            [
                'name' => 'My Tinkerbell Water Refilling Station',
                'municipality' => 'Ligao City',
                'address' => 'Ligao City, Albay',
                'latitude' => 13.24028,
                'longitude' => 123.53652,
                'phone' => null,
                'email' => 'ligao@aguaexpress.ph',
                'is_active' => true,
            ],
            // Source: Waze listing — St. Anthony St., San Juan, Tabaco (Place ID: ChIJz8CVjMetoTMRG7h40iwEpDw)
            [
                'name' => 'Happy Gallons Water Refilling Station',
                'municipality' => 'Tabaco City',
                'address' => 'St. Anthony Street, San Juan, Tabaco City, Albay',
                'latitude' => 13.35919,
                'longitude' => 123.72867,
                'phone' => '+63 52 203 0042',
                'email' => 'tabaco@aguaexpress.ph',
                'is_active' => true,
            ],
            // Source: Facebook page — Calle Once, Polangui
            [
                'name' => 'Heaven Eleven Water Refilling Station',
                'municipality' => 'Polangui',
                'address' => 'Calle Once, Polangui, Albay',
                'latitude' => 13.29377,
                'longitude' => 123.48439,
                'phone' => '+63 920 685 6854',
                'email' => 'polangui@aguaexpress.ph',
                'is_active' => true,
            ],
            // Source: Facebook page — Purok 4, Coro-Coro, Tiwi
            [
                'name' => 'Blue Droplets Water Refilling Station',
                'municipality' => 'Tiwi',
                'address' => 'Purok 4, Coro-Coro, Tiwi, Albay',
                'latitude' => 13.45692,
                'longitude' => 123.67969,
                'phone' => null,
                'email' => 'tiwi@aguaexpress.ph',
                'is_active' => true,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::updateOrCreate(
                ['name' => $branch['name']],
                $branch
            );
        }
    }
}
