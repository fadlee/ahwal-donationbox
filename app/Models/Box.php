<?php

namespace App\Models;

use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Box extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'location_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public static function uniqueCode(): string
    {
        return 'ds-' . substr(uniqid(), -7);
    }

    public static function makeGenerateQrCodesAction(): Action
    {
        return Action::make('generate')
            ->label('Generate QR Codes')
            ->form([
                TextInput::make('count')
                    ->label('Number of QR Codes')
                    ->default(10)
                    ->required()
                    ->numeric(),
            ])
            ->color('gray')
            ->icon('heroicon-o-circle-stack')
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
            });
    }
}
