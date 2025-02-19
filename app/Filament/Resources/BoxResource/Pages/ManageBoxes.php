<?php

namespace App\Filament\Resources\BoxResource\Pages;

use App\Filament\Pages\ActivateQrCode;
use App\Filament\Pages\PrintQrCodes;
use App\Filament\Resources\BoxResource;
use App\Models\Box;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageBoxes extends ManageRecords
{
    protected static string $resource = BoxResource::class;

    public function getHeaderActions(): array
    {
        return [
            Action::make('print')
                ->label('Cetak QR Code')
                ->icon('heroicon-o-printer')
                ->url(PrintQrCodes::getUrl()),
            Action::make('activate')
                ->label('Aktifkan QR Code')
                ->icon('heroicon-o-qr-code')
                ->url(ActivateQrCode::getUrl()),
            Box::makeGenerateQrCodesAction(),
        ];
    }
}
