{{-- Ícone do WhatsApp nas listas "Entre associados": só de quem autorizou mostrar o celular. --}}
@if ($url)
    <a href="{{ $url }}" target="_blank" rel="noopener" title="{{ $title }}" aria-label="{{ $title }}"
        class="flex size-9 shrink-0 items-center justify-center rounded-full text-[#1f9d55] ring-1 ring-stone-200 transition hover:bg-[#25d366] hover:text-white hover:ring-[#25d366]">
        @svg('rede-whatsapp', 'size-4')
    </a>
@else
    {{-- Mesmo espaço do botão, para datas e números ficarem alinhados na lista. --}}
    <span class="size-9 shrink-0" aria-hidden="true"></span>
@endif
