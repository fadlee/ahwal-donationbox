<?php

namespace App\Filament\Resources\LocationResource\Pages;

use App\Filament\Resources\LocationResource;
use Filament\Actions;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Pages\ViewRecord;

class ViewLocation extends ViewRecord
{
    protected static string $resource = LocationResource::class;

    public function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->modalWidth('lg'),
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Lokasi')
                    ->schema(LocationResource::getFormSchema()),
            ]);
    }
}
