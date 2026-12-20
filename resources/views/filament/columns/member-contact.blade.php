{{-- Lista de associados: telefone (abre o WhatsApp) e e-mail (abre o programa de e-mail), um embaixo do outro. --}}
@php($member = $getRecord())
@php($whatsapp = \App\Support\Phone::whatsappUrl($member->phone))
<div class="fi-ta-text grid gap-1 px-3 py-4 text-sm">
    @if ($whatsapp)
        <a href="{{ $whatsapp }}" target="_blank" rel="noopener" title="Conversar no WhatsApp" class="inline-flex items-center gap-1.5 text-gray-950 hover:underline dark:text-white">
            <x-filament::icon icon="heroicon-o-chat-bubble-left-ellipsis" class="size-4 shrink-0 text-success-600" />
            {{ \App\Support\Phone::format($member->phone) }}
        </a>
    @elseif (filled($member->phone))
        <span class="inline-flex items-center gap-1.5 text-gray-950 dark:text-white">
            <x-filament::icon icon="heroicon-o-phone" class="size-4 shrink-0 text-gray-400" />
            {{ $member->phone }}
        </span>
    @endif
    @if (filled($member->email))
        <a href="mailto:{{ $member->email }}" title="Escrever para {{ $member->email }}" class="inline-flex min-w-0 items-center gap-1.5 text-gray-500 hover:underline dark:text-gray-400">
            <x-filament::icon icon="heroicon-o-envelope" class="size-4 shrink-0 text-gray-400" />
            <span class="truncate">{{ $member->email }}</span>
        </a>
    @endif
    @if (blank($member->phone) && blank($member->email))
        <span class="text-gray-400">—</span>
    @endif
</div>
