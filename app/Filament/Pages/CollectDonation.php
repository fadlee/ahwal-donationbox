<?php

namespace App\Filament\Pages;

use App\Models\Box;
use App\Models\Donation;
use App\Models\Location;
use Fadlee\FilamentQrCodeField\Forms\Components\QrCodeInput;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\HtmlString;

class CollectDonation extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static string $view = 'filament.pages.filament-form';

    protected static ?string $navigationGroup = 'Proses';
    protected static ?int $navigationSort = 10;

    protected static ?string $title = 'Catat Donasi';

    public string $submitButtonLabel = 'Catat Donasi';
    public string $submitButtonAlignment = 'left';

    public ?array $data = [];

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->statepath('data')
            ->schema([
                Forms\Components\Section::make()
                    ->description('Gunakan form berikut untuk mencatat donasi dari kotak yang ditempeli QR Code.')
                    ->maxWidth('lg')
                    ->schema([
                        QrCodeInput::make('qr_code')
                            ->label('QR Code')
                            ->rules([
                                fn (): \Closure => function (string $attribute, $value, \Closure $fail) {
                                    $box = Box::where('code', $value)->first();
                                    if (!$box) {
                                        return $fail('QR Code tidak valid.');
                                    }
                                    if (!$box->location_id) {
                                        return $fail('QR Code belum diaktifkan.');
                                    }
                                },
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $this->validateOnly('data.qr_code');

                                $box = Box::where('code', $state)
                                    ->with('location')
                                    ->first();

                                $set('location_details', <<<HTML
                                    <div><strong>Lokasi:</strong> {$box->location->name}</div>
                                    <div><strong>Alamat:</strong> {$box->location->address}</div>
                                    <div><strong>Kontak Person:</strong> {$box->location->contact_number} ({$box->location->contact_name})</div>
                                HTML);

                                $set('box_id', $box->id);
                                $set('location_id', $box->location_id);
                                $set('alert', '');
                            }),
                        Forms\Components\Placeholder::make('alert')
                            ->hiddenLabel()
                            ->hidden(fn($get) => empty($get('alert')))
                            ->content(fn ($state) => new HtmlString("<span class=\"text-red-500\">$state</span>")),
                        Forms\Components\Placeholder::make('location_details')
                            ->label('Detail Kotak')
                            ->hidden(fn($get) => empty($get('location_details')))
                            ->content(fn ($state) => new HtmlString($state)),
                        Forms\Components\Hidden::make('location_id'),
                        Forms\Components\Hidden::make('box_id'),
                        Forms\Components\TextInput::make('amount')
                            ->label('Jumlah Uang (Rp)')
                            ->numeric()
                            ->required()
                            ->visible(fn($get) => !empty($get('location_details'))),
                        Forms\Components\Textarea::make('meta.notes')
                            ->label('Catatan')
                            ->visible(fn($get) => !empty($get('location_details'))),
                    ]),
            ]);
    }

    public function submit()
    {
        $donation = Donation::create($this->form->getState());

        Notification::make()
            ->title('Success')
            ->body('Donasi berhasil dicatat.')
            ->success()
            ->send();

        $this->form->fill();
    }
}
