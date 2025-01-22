<?php

namespace App\Filament\Pages;

use App\Models\Box;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class PrintQrCodes extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-printer';

    protected static string $view = 'filament.pages.filament-form';

    protected static ?string $title = 'Print QR Codes';

    protected static ?string $navigationGroup = 'Process';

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
                            ->schema([
                                // Forms\Components\Fieldset::make('Filter QR Codes')
                                //     ->schema([
                                //         Forms\Components\Toggle::make('is_active')
                                //             ->label('Active')
                                //             ->live(),
                                //         Forms\Components\Toggle::make('has_location')
                                //             ->label('Has Location')
                                //             ->live(),
                                //     ])->columnSpan(1),
                                Forms\Components\CheckboxList::make('codes')
                                    ->label('Select Codes to Print')
                                    ->options(function (Forms\Get $get) {
                                        return Box::query()
                                            ->when($get('is_active'), function ($query) use ($get) {
                                                $query->where('is_active', $get('is_active'));
                                            })
                                            ->when($get('has_location'), function ($query) {
                                                $query->whereHas('location');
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
        Cache::set('qrcodes', $this->data['codes'], 60);
        redirect()->route('qr.print');
    }
}
