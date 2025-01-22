<?php

namespace App\Filament\Resources\BoxResource\Pages;

use App\Filament\Resources\BoxResource;
use App\Models\Box;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageBoxes extends ManageRecords
{
    protected static string $resource = BoxResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generate')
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
