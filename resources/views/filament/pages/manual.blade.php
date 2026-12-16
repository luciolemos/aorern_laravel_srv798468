<x-filament-panels::page>
    <x-filament::tabs>
        @foreach (\App\Filament\Pages\Manual::DOCS as $key => $item)
            <x-filament::tabs.item :active="$doc === $key" wire:click="$set('doc', '{{ $key }}')">
                {{ $item['label'] }}
            </x-filament::tabs.item>
        @endforeach
    </x-filament::tabs>

    <x-filament::section>
        <div class="fi-prose aore-manual max-w-none">
            {{ $this->getContent() }}
        </div>
    </x-filament::section>
</x-filament-panels::page>
