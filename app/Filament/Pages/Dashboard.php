<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DonationStatsOverview;
use App\Filament\Widgets\LatestDonations;
use App\Filament\Widgets\DonationTrendChart;
use Filament\Forms\Form;
use Filament\Pages\Dashboard as BaseDashboard;
use Malzariey\FilamentDaterangepickerFilter\Fields\DateRangePicker;

class Dashboard extends BaseDashboard
{
    Use BaseDashboard\Concerns\HasFiltersForm;

    public function mount()
    {
        $this->filters ??= [
            'date_range' => now()->subMonths(12)->format('Y-m-d').' - '.now()->format('Y-m-d'),
        ];
    }

    public function persistsFiltersInSession(): bool
    {
        return false;
    }

    public function getTitle(): string
    {
        return 'Dasbor';
    }

    public function getWidgets(): array
    {
        return [
            DonationStatsOverview::class,
            DonationTrendChart::class,
            LatestDonations::class,
        ];
    }

    public function filtersForm(Form $form): Form
    {
        return $form
            ->schema([
                DateRangePicker::make('date_range')
                    ->prefixIcon('heroicon-m-calendar')
                    ->hiddenLabel()
                    ->displayFormat('YYYY-MM-DD')
                    ->useRangeLabels()
                    ->format('Y-m-d')
                    ->ranges([
                        'Hari Ini' => [now(), now()],
                        '7 Hari Terakhir' => [now()->subDays(6), now()],
                        '30 Hari Terakhir' => [now()->subDays(29), now()],
                        '3 Bulan Terakhir' => [now()->subMonths(3)->startOfDay(), now()],
                        '6 Bulan Terakhir' => [now()->subMonths(6)->startOfDay(), now()],
                        '12 Bulan Terakhir' => [now()->subMonths(12)->startOfDay(), now()],
                        'Tahun Ini' => [now()->startOfYear(), now()],
                        'Tahun Lalu' => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
                    ])
                    ->columnStart(3),
            ])
            ->columns(3);
    }
}
