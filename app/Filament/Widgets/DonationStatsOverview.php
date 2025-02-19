<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use App\Models\Location;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Flowframe\Trend\Trend;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DonationStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        $dateRange = $this->filters['date_range'] ?? now()->subMonths(12)->format('Y-m-d').' - '.now()->format('Y-m-d');
        [$startDate, $endDate] = explode(' - ', $dateRange);

        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);
        $previousStartDate = Carbon::parse($startDate)->subDays(abs($endDate->diffInDays($startDate)));

        // Determine the appropriate interval based on date range
        $daysDiff = abs($endDate->diffInDays($startDate));
        if ($daysDiff <= 7) {
            $interval = 'day';
        } elseif ($daysDiff <= 120) {
            $interval = 'week';
        } else {
            $interval = 'month';
        }

        // Current period totals
        $totalDonations = Donation::whereBetween('created_at', [$startDate, $endDate])
            ->sum('amount');

        // Previous period totals for comparison
        $previousDonations = Donation::whereBetween('created_at', [$previousStartDate, $startDate])
            ->sum('amount');

        $percentageChange = $previousDonations > 0
            ? (($totalDonations - $previousDonations) / $previousDonations) * 100
            : 0;

        // Get donation trend data
        $donationTrend = Trend::query(Donation::query())
            ->between(
                start: $startDate,
                end: $endDate,
            );

        if ($interval === 'day') {
            $donationTrend = $donationTrend->perDay();
        } elseif ($interval === 'week') {
            $donationTrend = $donationTrend->perWeek();
        } else {
            $donationTrend = $donationTrend->perMonth();
        }
        $donationTrend = $donationTrend->sum('amount');

        // Locations with donations in the period
        $totalLocations = Location::whereHas('donations', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        })->count();

        $previousLocations = Location::whereHas('donations', function ($query) use ($previousStartDate, $startDate) {
            $query->whereBetween('created_at', [$previousStartDate, $startDate]);
        })->count();

        $locationsPercentageChange = $previousLocations > 0
            ? (($totalLocations - $previousLocations) / $previousLocations) * 100
            : 0;

        // Get locations trend data
        $locationsTrend = Trend::model(Location::class)
            ->between(
                start: $startDate,
                end: $endDate,
            );

        if ($interval === 'day') {
            $locationsTrend = $locationsTrend->perDay();
        } elseif ($interval === 'week') {
            $locationsTrend = $locationsTrend->perWeek();
        } else {
            $locationsTrend = $locationsTrend->perMonth();
        }
        $locationsTrend = $locationsTrend->count();

        // Average donation in the period
        $donationCount = Donation::whereBetween('created_at', [$startDate, $endDate])->count();
        $averageDonation = $donationCount > 0 ? $totalDonations / $donationCount : 0;

        $previousDonationCount = Donation::whereBetween('created_at', [$previousStartDate, $startDate])->count();
        $previousAverage = $previousDonationCount > 0
            ? $previousDonations / $previousDonationCount
            : 0;

        $averagePercentageChange = $previousAverage > 0
            ? (($averageDonation - $previousAverage) / $previousAverage) * 100
            : 0;

        // Get average donation trend data
        $averageTrend = Trend::query(Donation::query())
            ->between(
                start: $startDate,
                end: $endDate,
            );

        $averageLabel = 'Rata-rata Donasi per Bulan';
        if ($interval === 'day') {
            $averageTrend = $averageTrend->perDay();
            $averageLabel = 'Rata-rata Donasi per Hari';
        } elseif ($interval === 'week') {
            $averageTrend = $averageTrend->perWeek();
            $averageLabel = 'Rata-rata Donasi per Minggu';
        } else {
            $averageTrend = $averageTrend->perMonth();
        }
        $averageTrend = $averageTrend->average('amount');

        return [
            Stat::make('Total Donasi', 'Rp ' . number_format($totalDonations, 0, ',', '.'))
                ->description($percentageChange > 0 ? '+' . number_format($percentageChange, 1) . '%' : number_format($percentageChange, 1) . '%')
                ->descriptionIcon($percentageChange > 0 ? 'heroicon-m-arrow-trending-up' : ($percentageChange < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus'))
                ->color($percentageChange > 0 ? 'success' : ($percentageChange < 0 ? 'danger' : 'gray'))
                ->chart($donationTrend->map(fn ($value) => $value->aggregate)->toArray()),

            Stat::make($averageLabel, 'Rp ' . number_format($averageDonation, 0, ',', '.'))
                ->description($averagePercentageChange > 0 ? '+' . number_format($averagePercentageChange, 1) . '%' : number_format($averagePercentageChange, 1) . '%')
                ->descriptionIcon($averagePercentageChange > 0 ? 'heroicon-m-arrow-trending-up' : ($averagePercentageChange < 0 ? 'heroicon-m-arrow-trending-down' : 'heroicon-m-minus'))
                ->color($averagePercentageChange > 0 ? 'success' : ($averagePercentageChange < 0 ? 'danger' : 'gray'))
                ->chart($averageTrend->map(fn ($value) => $value->aggregate)->toArray()),

            Stat::make('Total Lokasi', number_format($totalLocations))
                // ->description($locationsPercentageChange > 0 ? '+' . number_format($locationsPercentageChange, 1) . '%' : number_format($locationsPercentageChange, 1) . '%')
                // ->descriptionIcon($locationsPercentageChange > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                // ->color($locationsPercentageChange > 0 ? 'success' : 'danger')
                // ->chart($locationsTrend->map(fn ($value) => $value->aggregate)->toArray()),

        ];
    }
}
