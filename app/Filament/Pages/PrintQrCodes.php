<?php

namespace App\Filament\Pages;

use App\Models\Box;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class PrintQrCodes extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-printer';
    protected static ?int $navigationSort = 30;

    protected static string $view = 'filament.pages.filament-form';

    protected static ?string $title = 'Cetak QR Code';

    protected static ?string $navigationGroup = 'Proses';

    public string $submitButtonLabel = 'Print';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\Section::make()
                            ->description('Cetak QR Code untuk ditempelkan di kotak.')
                            ->schema([
                                Forms\Components\Fieldset::make('Filter QR Code')
                                    ->schema([
                                        Forms\Components\Select::make('limit')
                                            ->label('Limit')
                                            ->options([
                                                10 => 10,
                                                25 => 25,
                                                50 => 50,
                                                100 => 100,
                                            ])
                                            ->default(25)
                                            ->live()
                                            ->columnSpan(1),
                                        Forms\Components\ToggleButtons::make('condition')
                                            ->label('Kondisi')
                                            ->inline()->grouped()
                                            ->options([
                                                'all' => 'Semua',
                                                'has_location' => 'Aktif',
                                                'has_no_location' => 'Belum Aktif',
                                            ])
                                            ->default('has_no_location')
                                            ->live()
                                            ->columnSpan(2),
                                    ])
                                    ->columns(4)
                                    ->columnSpanFull(),
                                Forms\Components\CheckboxList::make('codes')
                                    ->label('Pilih kode yang akan dicetak')
                                    ->options(function (Forms\Get $get) {
                                        return Box::query()
                                            ->limit($get('limit'))
                                            ->when($get('condition') == 'has_no_location', function ($query) {
                                                $query->whereNull('location_id');
                                            })
                                            ->when($get('condition') == 'has_location', function ($query) {
                                                $query->whereHas('location');
                                            })
                                            ->when($get('condition') == 'all', function ($query) {
                                                //
                                            })
                                            ->pluck('code', 'code')
                                            ->toArray();
                                    })
                                    ->bulkToggleable()
                                    ->columns(4)
                                    ->required(),
                            ])->columnSpan(2),
                    ]),
            ]);
    }

    public function submit()
    {
        Cache::set('qrcodes', $this->form->getState()['codes'], 60);
        redirect()->route('qr.print');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate')
                ->label('Generate QR Codes')
                ->form([
                    Forms\Components\TextInput::make('count')
                        ->label('Number of QR Codes')
                        ->default(10)
                        ->required()
                        ->numeric(),
                ])
                ->color('gray')
                ->icon('heroicon-o-qr-code')
                ->modalWidth('md')
                ->action(function (array $data): void {
                    for ($i = 0; $i < $data['count']; $i++) {
                        Box::create(['code' => Box::uniqueCode()]);
                    }

                    Notification::make()
                        ->title('Success')
                        ->body($data['count'] . ' QR Codes generated successfully.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
