<?php

namespace App\Filament\Resources\DonationResource\Pages;

use App\Filament\Pages\CollectDonation;
use App\Filament\Resources\DonationResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageDonations extends ManageRecords
{
    protected static string $resource = DonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('create')
                ->label('Catat Donasi')
                ->icon('heroicon-o-pencil')
                ->url(CollectDonation::getUrl()),
        ];
    }
}
