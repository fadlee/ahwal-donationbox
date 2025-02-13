<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class DonationStatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        $totalDonations = Donation::sum('amount');
        $lastMonthDonations = Donation::where('created_at', '<=', now()->subMonth())
            ->sum('amount');
        $percentageChange = $lastMonthDonations > 0 
            ? (($totalDonations - $lastMonthDonations) / $lastMonthDonations) * 100 
            : 0;

        $totalDonors = Donation::select('collected_by')
            ->distinct()
            ->count();
        $lastMonthDonors = Donation::where('created_at', '<=', now()->subMonth())
            ->select('collected_by')
            ->distinct()
            ->count();
        $donorsPercentageChange = $lastMonthDonors > 0 
            ? (($totalDonors - $lastMonthDonors) / $lastMonthDonors) * 100 
            : 0;

        $averageDonation = $totalDonations > 0 ? $totalDonations / Donation::count() : 0;
        $lastMonthAverage = $lastMonthDonations > 0 
            ? $lastMonthDonations / Donation::where('created_at', '<=', now()->subMonth())->count() 
            : 0;
        $averagePercentageChange = $lastMonthAverage > 0 
            ? (($averageDonation - $lastMonthAverage) / $lastMonthAverage) * 100 
            : 0;

        return [
            Stat::make('Total Donations', 'Rp ' . number_format($totalDonations, 0, ',', '.'))
                ->description($percentageChange > 0 ? '+' . number_format($percentageChange, 1) . '%' : number_format($percentageChange, 1) . '%')
                ->descriptionIcon($percentageChange > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($percentageChange > 0 ? 'success' : 'danger'),

            Stat::make('Total Donors', number_format($totalDonors))
                ->description($donorsPercentageChange > 0 ? '+' . number_format($donorsPercentageChange, 1) . '%' : number_format($donorsPercentageChange, 1) . '%')
                ->descriptionIcon($donorsPercentageChange > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($donorsPercentageChange > 0 ? 'success' : 'danger'),

            Stat::make('Average Donation', 'Rp ' . number_format($averageDonation, 0, ',', '.'))
                ->description($averagePercentageChange > 0 ? '+' . number_format($averagePercentageChange, 1) . '%' : number_format($averagePercentageChange, 1) . '%')
                ->descriptionIcon($averagePercentageChange > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($averagePercentageChange > 0 ? 'success' : 'danger'),
        ];
    }
}
