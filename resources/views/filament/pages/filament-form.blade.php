<x-filament-panels::page>
    <x-filament-panels::form wire:submit="submit">
        {{ $this->form }}

        <div class="flex {{ isset($this->submitButtonAlignment) && $this->submitButtonAlignment == 'right' ? 'justify-end' : '' }}">
            <x-filament::button type="submit" size="lg">
                {{ isset($this->submitButtonLabel) ? $this->submitButtonLabel : 'Submit' }}
            </x-filament::button>
        </div>
    </x-filament-panels::form>
</x-filament-panels::page>
