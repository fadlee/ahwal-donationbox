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

        // Create donations for each month in the last 12 months
        // with increasing trend and some random variations
        for ($i = 11; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $baseAmount = 3000000; // Base amount of 3 million
            $trendIncrease = (5 - $i) * 500000; // Increase by 500k each month

            // Create 10-15 donations for each month
            $numberOfDonations = rand(10, 15);

            for ($j = 0; $j < $numberOfDonations; $j++) {
                $user = $users->random();
                $box = $boxes->random();
                $location = $locations->random();

                // Calculate random amount around the trend
                $randomVariation = rand(-200000, 200000);
                $amount = $baseAmount + $trendIncrease + $randomVariation;

                // Create donation with a random day in the month
                $randomDay = rand(1, $monthDate->daysInMonth);
                $donationDate = $monthDate->copy()->setDay($randomDay);

                Donation::create([
                    'location_id' => $location->id,
                    'box_id' => $box->id,
                    'amount' => $amount,
                    'collected_by' => $user->id,
                    'meta' => json_encode([
                        'payment_method' => $this->getRandomPaymentMethod(),
                        'notes' => 'Sample donation for testing',
                        'transaction_date' => $donationDate->format('Y-m-d H:i:s')
                    ]),
                    'created_at' => $donationDate,
                    'updated_at' => $donationDate,
                ]);
            }
        }
    }

    private function getRandomPaymentMethod(): string
    {
        $methods = ['QRIS', 'Bank Transfer', 'E-Wallet', 'Cash'];
        return $methods[array_rand($methods)];
    }
}
