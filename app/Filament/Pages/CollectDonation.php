<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Pages\Page;

class CollectDonation extends Page
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static string $view = 'filament.pages.filament-form';

    protected static ?string $navigationGroup = 'Process';

    public ?array $data = [];

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->statePath('data')
            ->schema([
                Forms\Components\Placeholder::make('Under Construction')
            ]);
    }

    public function submit()
    {
        dd($this->data);
    }
}
