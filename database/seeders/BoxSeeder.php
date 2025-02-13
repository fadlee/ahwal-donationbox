<?php

namespace Database\Seeders;

use App\Models\Box;
use App\Models\Location;
use Illuminate\Database\Seeder;

class BoxSeeder extends Seeder
{
    public function run(): void
    {
        $locations = Location::all();

        foreach ($locations as $location) {
            // Create 2-3 boxes for each location
            $numBoxes = rand(2, 3);
            for ($i = 1; $i <= $numBoxes; $i++) {
                Box::create([
                    'code' => "BOX-" . strtoupper(substr($location->name, 0, 3)) . "-{$i}",
                    'location_id' => $location->id,
                    'is_active' => true
                ]);
            }
        }
    }
}
