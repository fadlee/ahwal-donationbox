<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DonationChart;
use App\Filament\Widgets\DonationStatsOverview;
use App\Filament\Widgets\LatestDonations;
use Filament\Pages\Dashboard as BasePage;

class Dashboard extends BasePage
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.pages.dashboard';

    public function getHeaderWidgets(): array
    {
        return [
            DonationStatsOverview::class,
        ];
    }

    public function getWidgets(): array
    {
        return [
            DonationChart::class,
            LatestDonations::class,
        ];
    }
}
