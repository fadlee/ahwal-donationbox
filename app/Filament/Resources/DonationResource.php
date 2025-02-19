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
                QrCodeInput::make('qr_code')
                    ->label('Scan QR Code')
                    ->visibleOn('create')
                    ->required()
                    ->rules([
                        fn (): \Closure => function (string $attribute, $value, \Closure $fail) {
                            $box = Box::where('code', $value)->first();
                            if (!$box) {
                                $fail('QR Code tidak valid.');
                            }
                            if (!$box->location_id) {
                                $fail('QR Code belum diaktivasi.');
                            }
                        },
                    ])
                    ->live()
                    ->afterStateUpdated(function (Forms\Set $set, $state, \Livewire\Component $livewire) {;
                        // trigger validation on change
                        $livewire->validate();

                        // auto fill box based on qr code
                        $box = Box::where('code', $state)->first();
                        if ($box?->id) {
                            $set('box_id', $box->id);
                        }
                        $set('location_id', $box?->location_id);
                    }),
                Forms\Components\Select::make('box_id')
                    ->label('Kode Kotak')
                    ->relationship('box', 'code')
                    ->searchable()
                    ->disabled()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function (Forms\Set $set, $state) {
                        // auto fill location based on box
                        $box = Box::find($state);
                        $set('location_id', $box->location_id);
                    }),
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
                Forms\Components\Hidden::make('collected_by')
                    ->default(auth()->user()->id),
            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('location.name')
                    ->label('Lokasi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('box.code')
                    ->label('Kode Kotak')
                    ->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Jumlah')
                    ->money()
                    ->sortable(),
                Tables\Columns\TextColumn::make('collectedBy.name')
                    ->label('Nama Petugas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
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
