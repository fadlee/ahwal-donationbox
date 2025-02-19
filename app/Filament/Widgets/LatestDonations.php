<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Carbon;

class LatestDonations extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Donasi Terbaru';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        $dateRange = $this->filters['date_range'] ?? now()->subMonths(12)->format('Y-m-d').' - '.now()->format('Y-m-d');
        [$startDate, $endDate] = explode(' - ', $dateRange);

        return $table
            ->query(
                Donation::query()
                    ->whereBetween('created_at', [
                        Carbon::parse($startDate),
                        Carbon::parse($endDate),
                    ])
                    ->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('location.name')
                    ->label('Lokasi')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('box.code')
                    ->label('Kotak')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('collector.name')
                    ->label('Petugas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money('IDR')
                    ->sortable()
                    ->alignRight(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 10, 25, 50])
            ->defaultPaginationPageOption(5);
    }
}
