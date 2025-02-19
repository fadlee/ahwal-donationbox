<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Flowframe\Trend\Trend;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DonationTrendChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $pollingInterval = '15s';

    public function getHeading(): string
    {
        $dateRange = $this->filters['date_range'] ?? now()->subMonths(12)->format('Y-m-d').' - '.now()->format('Y-m-d');
        [$startDate, $endDate] = explode(' - ', $dateRange);

        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        $daysDiff = abs($endDate->diffInDays($startDate));
        
        return match(true) {
            $daysDiff <= 7 => 'Tren Donasi Harian',
            $daysDiff <= 120 => 'Tren Donasi Mingguan',
            default => 'Tren Donasi Bulanan',
        };
    }

    protected function getData(): array
    {
        $dateRange = $this->filters['date_range'] ?? now()->subMonths(12)->format('Y-m-d').' - '.now()->format('Y-m-d');
        [$startDate, $endDate] = explode(' - ', $dateRange);

        $startDate = Carbon::parse($startDate);
        $endDate = Carbon::parse($endDate);

        // Determine the appropriate interval based on date range
        $daysDiff = abs($endDate->diffInDays($startDate));
        if ($daysDiff <= 7) {
            $interval = 'day';
        } elseif ($daysDiff <= 120) {
            $interval = 'week';
        } else {
            $interval = 'month';
        }

        $query = Donation::query()
            ->whereBetween('created_at', [
                $startDate,
                $endDate,
            ]);

        if ($interval === 'day') {
            $data = Trend::query($query)
                ->between(
                    start: $startDate,
                    end: $endDate,
                )
                ->perDay()
                ->sum('amount');
        } elseif ($interval === 'week') {
            // Custom weekly aggregation
            $data = $query
                ->select([
                    DB::raw('DATE(DATE_SUB(created_at, INTERVAL WEEKDAY(created_at) DAY)) as date'),
                    DB::raw('SUM(amount) as aggregate')
                ])
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->map(function ($item) {
                    return (object)[
                        'date' => $item->date,
                        'aggregate' => $item->aggregate
                    ];
                });
        } else {
            $data = Trend::query($query)
                ->between(
                    start: $startDate,
                    end: $endDate,
                )
                ->perMonth()
                ->sum('amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Donasi',
                    'data' => $data->map(fn ($value) => $value->aggregate),
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(147, 51, 234, 0.1)',
                    'borderColor' => 'rgb(147, 51, 234)',
                    'tension' => 0.3,
                ]
            ],
            'labels' => $data->map(function ($value) use ($interval) {
                $date = Carbon::parse($value->date);
                return match($interval) {
                    'day' => $date->translatedFormat('d M'),
                    'week' => sprintf(
                        '%s - %s', 
                        $date->translatedFormat('d M'),
                        $date->addDays(6)->translatedFormat('d M Y')
                    ),
                    default => $date->translatedFormat('M Y'),
                };
            }),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
