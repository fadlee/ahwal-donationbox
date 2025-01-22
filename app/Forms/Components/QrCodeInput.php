<?php

namespace App\Forms\Components;

use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;

class QrCodeInput extends TextInput
{
    protected string $view = 'forms.components.qr-code-input';

    protected function setUp(): void
    {
        parent::setUp();

        // Set default properties for the BarcodeInput
        $this->label('QR Code Input')
            ->readOnly()
            ->placeholder('Scan QR code...');
    }

    /**
     * Set a custom icon for the barcode input.
     *
     * @param  string  $icon  The SVG or HTML for the icon.
     */
    public function icon(string $icon): static
    {
        return $this->extraAttributes(['icon' => $icon]);
    }
}
