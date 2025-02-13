<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BoxResource\Pages;
use App\Filament\Resources\BoxResource\RelationManagers;
use App\Models\Box;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;

class BoxResource extends Resource
{
    protected static ?string $model = Box::class;

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationGroup = 'Data';

    protected static ?int $navigationSort = 2;

    public static function getModelLabel(): string
    {
        return 'Kode';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Kode';
    }

    public static function canAccess(): bool
    {
        return auth()->user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\TextInput::make('code')
                //     ->default(Box::uniqueCode())
                //     ->required()
                //     ->readOnly(),
                Forms\Components\Select::make('location_id')
                    ->relationship('location', 'name')
                    ->searchable()
                    ->preload(),
                // Forms\Components\Toggle::make('is_active')
                //     ->required(),
            ])
            ->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->getStateUsing(function (Box $record) {
                        $src = route('qr.generate', $record->code);
                        $img = new HtmlString(<<<CODE
                            <div class="flex gap-2 items-center">
                                <img src="$src" alt="Qr Code" width="100" height="100">
                                $record->code
                            </div>
                        CODE);
                        return $img;
                    })
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('location.name')
                    ->default('-')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('donations_summary')
                    ->label('Donations')
                    ->getStateUsing(function (Box $record) {
                        $total = $record->donations()->count();
                        $amount = $record->donations()->sum('amount');
                        return "Rp " . number_format($amount, 0, ',', '.') . " ($total donasi)";
                    })
                    ->description(fn (Box $record): string => $record->donations()->exists()
                        ? 'Catatan terakhir: ' . $record->donations()->latest()->first()?->created_at?->diffForHumans()
                        : 'Tidak ada donasi'
                    ),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
                Tables\Filters\TernaryFilter::make('has_location')
                    ->nullable()
                    ->attribute('location_id'),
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
                    Tables\Actions\BulkAction::make('print')
                        ->label('Print QR Codes')
                        ->icon('heroicon-o-printer')
                        ->action(function (Collection $records) {
                            Cache::put('qrcodes', $records->pluck('code')->toArray(), 60);
                            redirect()->route('qr.print');
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBoxes::route('/'),
        ];
    }
}
