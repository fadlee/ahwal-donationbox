<?php

namespace App\Filament\Pages;

use App\Models\Box;
use App\Models\Location;
use DesignTheBox\BarcodeField\Forms\Components\BarcodeInput;
use Fadlee\FilamentQrCodeField\Forms\Components\QrCodeInput;
use Filament\Actions\Action;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Pages\Page;
use Filament\Forms;
use Filament\Notifications\Notification;

class ActivateQrCode extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';

    protected static string $view = 'filament.pages.filament-form';

    protected static ?string $navigationGroup = 'Proses';
    protected static ?int $navigationSort = 20;

    protected static ?string $title = 'Aktivasi QR Code';

    public string $submitButtonLabel = 'Aktivasi QR Code';
    public string $submitButtonAlignment = 'left';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->statepath('data')
            // ->model(new Box())
            ->schema([
                Forms\Components\Section::make()
                    ->description('Gunakan form berikut untuk mengaktifkan QR Code yang sudah dicetak dan ditempelkan di kotak.')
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
                                    if ($box?->location_id) {
                                        return $fail('QR Code sudah diaktifkan.');
                                    }
                                },
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, $set) {
                                $this->validateOnly('data.qr_code');

                                $box = Box::where('code', $state)->first();
                                $set('location_id', $box?->location_id);
                            }),
                        Forms\Components\Select::make('location_id')
                            ->label('Lokasi')
                            ->options(Location::all()->pluck('name', 'id'))
                            ->visible(
                                function($get) {
                                    // show only if the code valid and not yet activated
                                    $box = Box::where('code', $get('qr_code'))->first();
                                    if (!$box) return false;
                                    if ($box->location_id) return false;
                                    return true;
                                }
                            )
                            ->required()
                            ->searchable()
                            ->preload()
                            // ->createOptionForm([
                            //     Forms\Components\TextInput::make('name')
                            //         ->label('Nama Lokasi')
                            //         ->required()
                            //         ->maxLength(255),
                            //     Forms\Components\Textarea::make('address')
                            //         ->label('Alamat'),
                            //     Forms\Components\TextInput::make('contact_name')
                            //         ->label('Kontak Person'),
                            //     Forms\Components\TextInput::make('contact_number')
                            //         ->label('No. Telp/Whatsapp'),
                            // ])
                            // ->createOptionUsing(function ($data, $set, $get) {
                            //     return Location::create($data);
                            // })
                            // ->createOptionAction(function (Forms\Components\Actions\Action $action) {
                            //     $action->modalWidth('md')
                            //         ->modalHeading('Tambah Lokasi Baru');
                            // })
                            ,
                    ]),
            ]);
    }

    public function submit(): void
    {
        $data = $this->form->getState(); // this required for validation to works

        $box = Box::where('code', $data['qr_code'])->first();

        if (! $box) {
            Notification::make()
                ->title('Error')
                ->body('Invalid QR Code')
                ->warning()
                ->send();
            return;
        }

        if ($box->location_id) {
            Notification::make()
                ->title('Error')
                ->body('QR Code already registered')
                ->warning()
                ->send();
            return;
        }

        $box->update([
            'location_id' => $data['location_id'],
            'is_active' => true,
        ]);

        Notification::make()
            ->title('Success')
            ->body('QR Code berhasil diaktifkan.')
            ->success()
            ->send();

        $this->form->fill();
    }
}
