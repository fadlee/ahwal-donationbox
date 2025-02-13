<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class DonationChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Donasi';

    protected int | string | array $columnSpan = 'full';

    protected static ?string $pollingInterval = '15s';

    protected function getData(): array
    {
        $data = collect();

        // Get data for the last 12 months
        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $total = Donation::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('amount');

            $data->push([
                'month' => $month->translatedFormat('M'),
                'total' => $total,
            ]);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Donasi',
                    'data' => $data->pluck('total')->toArray(),
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(147, 51, 234, 0.1)',
                    'borderColor' => 'rgb(147, 51, 234)',
                    'tension' => 0.3,
                ]
            ],
            'labels' => $data->pluck('month')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
