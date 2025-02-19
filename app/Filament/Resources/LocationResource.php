<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LocationResource\Pages;
use App\Filament\Resources\LocationResource\RelationManagers;
use App\Models\Location;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'Data';

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'Lokasi';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Lokasi';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema(self::getFormSchema())
            ->columns(1);
    }

    public static function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('name')
                    ->label('Nama Lokasi')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('address')
                    ->label('Alamat')
                    ->maxLength(255),
                Forms\Components\TextInput::make('contact_name')
                    ->label('Kontak Person')
                    ->maxLength(255),
                Forms\Components\TextInput::make('contact_number')
                    ->label('Nomor Kontak Person')
                    ->maxLength(255),
                Forms\Components\Toggle::make('is_active')
                    ->label('Aktif')
                    ->required()
                    ->default(true),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Lokasi')
                    ->searchable()
                    ->formatStateUsing(fn (string $state, $record) => new HtmlString(<<<STR
                        $state<br>
                        $record->address
                    STR)),
                Tables\Columns\TextColumn::make('address')
                    ->label('Alamat')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('contact_name')
                    ->label('Kontak Person')
                    ->searchable()
                    ->formatStateUsing(fn (string $state, $record) => new HtmlString(<<<STR
                        $state<br>
                        $record->contact_number
                    STR)),
                Tables\Columns\TextColumn::make('contact_number')
                    ->label('Nomor Kontak')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('donations_summary')
                    ->label('Total Donasi')
                    ->getStateUsing(function (Location $record) {
                        $total = $record->donations()->count();
                        $amount = $record->donations()->sum('amount');
                        return "Rp " . number_format($amount, 0, ',', '.') . " ($total donasi)";
                    })
                    ->description(fn (Location $record): string => $record->donations()->exists()
                        ? 'Catatan terakhir: ' . $record->donations()->latest()->first()?->created_at?->diffForHumans()
                        : 'Tidak ada donasi'
                    )
                    ->sortable(query: fn ($query, $direction) => $query->withSum('donations', 'amount')->orderBy('donations_sum_amount', $direction)),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->modalWidth('lg'),
                    Tables\Actions\DeleteAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageLocations::route('/'),
            'view' => Pages\ViewLocation::route('/{record}'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DonationsRelationManager::class,
        ];
    }
}
