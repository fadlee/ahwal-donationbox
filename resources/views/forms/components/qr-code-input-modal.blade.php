<div x-data="{}"
    x-load-js="[@js(\Filament\Support\Facades\FilamentAsset::getScriptSrc('qrcode-scanner'))]"
></div>

<!-- Filament Modal for Barcode Scanner -->
<x-filament::modal id="barcode-scanner-modal">
    <x-slot name="header">
        <h2 class="text-lg font-semibold">
            Scan Barcode
        </h2>
    </x-slot>

    <div class="p-4">
        <div id="scanner-container">
            <video id="scanner" autoplay class="rounded-lg shadow" style="display: none;"></video>
            <div class="overlay">
                <div class="scan-area"></div>
            </div>
        </div>
    </div>

    <x-slot name="footer">
        <x-filament::button onclick="closeScannerModal()" color="danger">
            Close
        </x-filament::button>
    </x-slot>
</x-filament::modal>
