<?php

namespace App\Filament\Pages;

use App\Forms\Components\QrCodeInput;
use App\Models\Box;
use App\Models\Location;
use DesignTheBox\BarcodeField\Forms\Components\BarcodeInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Pages\Page;
use Filament\Forms;
use Filament\Notifications\Notification;

class RegisterQrCode extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-qr-code';

    protected static string $view = 'filament.pages.filament-form';

    protected static ?string $navigationGroup = 'Process';

    protected static ?string $title = 'Register QR Code';

    public string $submitButtonLabel = 'Register QR Code';
    public string $submitButtonAlignment = 'left';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->statepath('data')
            ->schema([
                // Forms\Components\TextInput::make('qr_code')
                //     ->required(),
                QrCodeInput::make('qr_code')
                    ->label('QR Code')
                    ->rules([
                        fn (): \Closure => function (string $attribute, $value, \Closure $fail) {
                            if (!Box::where('code', $value)->exists()) {
                                $fail('The QR Code is invalid.');
                            }
                        },
                    ])
                    ->required()
                    ->live(),
                Forms\Components\Select::make('location_id')
                    ->label('Location')
                    ->options(Location::all()->pluck('name', 'id'))
                    ->visible(fn($get) => $get('qr_code'))
                    ->required()
                    ->searchable()
                    ->preload(),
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
            ->body('QR Code registered successfully.')
            ->success()
            ->send();

        $this->form->fill();
    }
}
