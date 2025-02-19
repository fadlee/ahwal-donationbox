<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonationResource\Pages;
use App\Filament\Resources\DonationResource\Pages\ManageDonations;
use App\Filament\Resources\DonationResource\RelationManagers;
use App\Models\Box;
use App\Models\Donation;
use Fadlee\FilamentQrCodeField\Forms\Components\QrCodeInput;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationGroup = 'Data';

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return 'Donasi';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Donasi';
    }

    public static function canAccess(): bool
    {
        return auth()->id();
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('location_id')
                    ->label('Lokasi')
                    ->relationship('location', 'name')
                    ->required(fn ($get) => !empty($get('box_id')))
                    ->searchable()
                    ->preload(),
                Forms\Components\TextInput::make('amount')
                    ->label('Jumlah Donasi')
                    ->required(fn ($get) => !empty($get('box_id')))
                    ->numeric(),
                Forms\Components\Textarea::make('meta.notes')
                    ->label('Catatan'),
                Forms\Components\Select::make('collected_by')
                    ->label('Petugas')
                    ->relationship('collectedBy', 'name')
                    ->required(),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('location.name')
                    ->label('Lokasi')
                    ->searchable(),
                // Tables\Columns\TextColumn::make('box.code')
                //     ->label('Kode Kotak')
                //     ->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('collectedBy.name')
                    ->label('Nama Petugas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Pencatatan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('collector')
                    ->label('Petugas')
                    ->relationship('collectedBy', 'name'),
                Tables\Filters\SelectFilter::make('location')
                    ->label('Lokasi')
                    ->relationship('location', 'name'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->modalWidth('lg'),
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
            'index' => Pages\ManageDonations::route('/'),
        ];
    }
}
