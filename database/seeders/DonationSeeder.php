<?php

namespace Database\Seeders;

use App\Models\Box;
use App\Models\Donation;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Seeder;

class DonationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $boxes = Box::all();
        $locations = Location::all();

        // Create 20 sample donations
        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();
            $box = $boxes->random();
            $location = $locations->random();
            
            Donation::create([
                'location_id' => $location->id,
                'box_id' => $box->id,
                'amount' => rand(10000, 1000000), // Random amount between 10k and 1M
                'collected_by' => $user->id,
                'meta' => json_encode([
                    'payment_method' => $this->getRandomPaymentMethod(),
                    'notes' => 'Sample donation for testing',
                    'transaction_date' => now()->subDays(rand(0, 30))->format('Y-m-d H:i:s')
                ])
            ]);
        }
    }

    private function getRandomPaymentMethod(): string
    {
        $methods = ['QRIS', 'Bank Transfer', 'E-Wallet', 'Cash'];
        return $methods[array_rand($methods)];
    }
}
