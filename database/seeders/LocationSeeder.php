<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'name' => 'Masjid Al-Ikhlas',
                'address' => 'Jl. Ahmad Yani No. 123',
                'meta' => json_encode([
                    'city' => 'Jakarta Selatan',
                    'province' => 'DKI Jakarta',
                    'contact_person' => 'Ahmad',
                    'phone' => '08123456789'
                ])
            ],
            [
                'name' => 'Masjid Ar-Rahman',
                'address' => 'Jl. Sudirman No. 45',
                'meta' => json_encode([
                    'city' => 'Jakarta Pusat',
                    'province' => 'DKI Jakarta',
                    'contact_person' => 'Rahman',
                    'phone' => '08234567890'
                ])
            ],
            [
                'name' => 'Masjid An-Nur',
                'address' => 'Jl. Gatot Subroto No. 67',
                'meta' => json_encode([
                    'city' => 'Jakarta Timur',
                    'province' => 'DKI Jakarta',
                    'contact_person' => 'Nur',
                    'phone' => '08345678901'
                ])
            ]
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
