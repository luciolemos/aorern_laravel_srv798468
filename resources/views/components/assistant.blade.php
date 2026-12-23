{{-- Guardião, o assistente virtual: botão flutuante e janela de conversa (resources/js/assistant.js). --}}
@php($name = config('assistant.name'))
{{-- Rosto do Guardião: imagem gerada por IA, recortada só no rosto e na gola (public/images/assistente/guardiao.webp).
     O recorte deixa de fora bandeira, tarjas, insígnias e distintivos: não use a imagem inteira. --}}
@php($avatar = asset('images/assistente/guardiao.webp').'?v=1')

{{-- Pílula com texto no topo da página; depois de rolar (ou com o rodapé à vista) vira só o rosto (data-compact).
     Com o mouse em cima (ou foco pelo teclado), o rosto abre a pílula de novo. O selo "IA" fica sempre no canto. --}}
<button type="button" data-assistant-open data-assistant-launcher aria-haspopup="dialog" aria-controls="assistente"
    class="group fixed print:hidden right-4 bottom-4 z-40 flex items-center gap-3 rounded-sm border border-gold-500/40 bg-olive-950 py-2 pr-5 pl-2 text-left text-white shadow-xl shadow-black/30 transition-all duration-300 hover:border-gold-500 data-compact:gap-0 data-compact:pr-2 data-compact:hover:gap-3 data-compact:hover:pr-5 data-compact:focus-visible:gap-3 data-compact:focus-visible:pr-5 motion-reduce:transition-none sm:right-6 sm:bottom-6">
    <span class="relative shrink-0">
        <img src="{{ $avatar }}" alt="" width="40" height="40" class="size-10 rounded-sm">
        <span class="absolute -right-1.5 -bottom-1.5 rounded-sm bg-gold-500 px-1 font-mono text-[0.5625rem] leading-3.5 text-olive-950 ring-2 ring-olive-950" aria-hidden="true">IA</span>
    </span>
    {{-- O nome do botão para leitores de tela é este texto (visível ou não, no modo compacto), para bater com o que se vê. --}}
    <span class="max-w-64 overflow-hidden leading-tight whitespace-nowrap transition-all duration-300 group-data-compact:max-w-0 group-data-compact:opacity-0 group-data-compact:group-hover:max-w-64 group-data-compact:group-hover:opacity-100 group-data-compact:group-focus-visible:max-w-64 group-data-compact:group-focus-visible:opacity-100 motion-reduce:transition-none">
        <strong class="block font-display text-sm font-semibold tracking-[0.08em] uppercase">Dúvidas? Fale com o {{ $name }}</strong>
        <small class="block font-mono text-[0.6875rem] tracking-wider text-sand-300">Assistente virtual · IA</small>
    </span>
</button>

<div id="assistente" role="dialog" aria-modal="true" aria-labelledby="assistente-titulo" hidden data-assistant-panel
    class="fixed print:hidden inset-x-3 bottom-3 z-50 flex max-h-[min(40rem,calc(100dvh-1.5rem))] flex-col overflow-hidden rounded-sm bg-white shadow-2xl ring-1 ring-olive-950/20 sm:inset-x-auto sm:right-6 sm:bottom-6 sm:w-96">
    <div data-assistant data-endpoint="{{ route('assistant.ask') }}" data-history="{{ route('assistant.history') }}" data-token="{{ csrf_token() }}" class="flex min-h-0 flex-1 flex-col">
        <div class="h-1 bg-gradient-to-r from-olive-600 via-gold-500 to-olive-600"></div>
        <div class="flex items-center gap-3 bg-olive-950 px-4 py-3 text-white">
            <span class="relative shrink-0">
                <img src="{{ $avatar }}" alt="" width="40" height="40" class="size-10 rounded-sm">
                <span class="absolute -right-1.5 -bottom-1.5 rounded-sm bg-gold-500 px-1 font-mono text-[0.5625rem] leading-3.5 text-olive-950 ring-2 ring-olive-950">IA</span>
            </span>
            <div class="min-w-0 flex-1 leading-tight">
                <strong id="assistente-titulo" class="block font-display text-lg font-semibold tracking-[0.08em] uppercase">{{ $name }}</strong>
                <small class="block font-mono text-[0.6875rem] tracking-wider text-sand-300">Assistente virtual da {{ config('site.short_name') }} · IA</small>
            </div>
            <button type="button" data-assistant-reset hidden title="Nova conversa"
                class="rounded-sm px-2.5 py-1.5 font-display text-xs font-semibold tracking-[0.1em] text-sand-200 uppercase ring-1 ring-white/20 hover:bg-white/10">Nova conversa</button>
            <button type="button" data-assistant-close aria-label="Fechar conversa" title="Fechar"
                class="rounded-sm p-1.5 text-sand-200 hover:bg-white/10 hover:text-white">
                @svg('heroicon-o-x-mark', 'size-5')
            </button>
        </div>

        <div data-assistant-log aria-live="polite" class="min-h-48 flex-1 space-y-3 overflow-y-auto bg-sand-50 px-4 py-4 text-sm leading-relaxed">
            @php($statute = \App\Support\InstitutionalMenu::hasStatute())
            <p class="assistant-message mr-8 rounded-sm border-l-2 border-gold-500 bg-white px-4 py-2.5 text-stone-800 shadow-sm">
                <strong class="font-semibold text-olive-900">Olá! Sou o {{ $name }}, assistente virtual da {{ config('site.short_name') }}.</strong>
                @if ($statute)
                    Respondo dúvidas sobre a associação, a filiação, a diretoria, as turmas do NPOR e o Estatuto Social, indicando o artigo. Por onde começamos?
                @else
                    Tire suas dúvidas sobre a associação, a filiação, a diretoria e as turmas do NPOR. Como posso ajudar?
                @endif
            </p>
            {{-- Perguntas prontas: enviam ao tocar e somem depois da primeira pergunta (voltam em "Nova conversa"). --}}
            <div data-assistant-suggestions class="flex flex-wrap gap-2 pl-1" role="group" aria-label="Sugestões de perguntas">
                @foreach (array_filter(['Como me filiar?', $statute ? 'Quem pode votar?' : 'Quem é a diretoria?', $statute ? 'Como funciona a anuidade?' : 'Onde fica a sede?']) as $suggestion)
                    <button type="button" data-assistant-suggestion
                        class="rounded-full border border-olive-300 bg-white px-3 py-1.5 text-xs font-medium text-olive-800 transition hover:border-gold-500 hover:bg-gold-300/30">{{ $suggestion }}</button>
                @endforeach
            </div>
        </div>

        <form data-assistant-form class="border-t border-sand-200 bg-white px-3 pt-3">
            <label for="assistente-pergunta" class="sr-only">Sua pergunta</label>
            <div class="flex items-end gap-2">
                <textarea id="assistente-pergunta" name="question" rows="1" maxlength="{{ config('assistant.max_question_length') }}" placeholder="Escreva sua dúvida…" required
                    class="max-h-32 min-h-10 flex-1 resize-none rounded-sm border border-stone-300 px-3 py-2 text-sm text-stone-800 placeholder:text-stone-400 focus:border-olive-600 focus:outline-none"></textarea>
                <button type="submit" disabled aria-label="Enviar pergunta" title="Enviar"
                    class="grid size-10 shrink-0 place-items-center rounded-sm bg-gold-500 text-olive-950 hover:bg-gold-400 disabled:opacity-40">
                    @svg('heroicon-o-paper-airplane', 'size-5')
                </button>
            </div>
        </form>
        <p class="bg-white px-4 pt-2 pb-3 text-[0.6875rem] leading-snug text-stone-500">
            Não envie dados pessoais. Respostas geradas por IA podem ter erros; pedidos de filiação são analisados pela secretaria.
            <a href="{{ route('privacy') }}#assistente" class="font-medium text-olive-700 underline underline-offset-2">Privacidade</a> ·
            <a href="https://wa.me/{{ config('site.contact.whatsapp') }}?text={{ rawurlencode(config('site.contact.whatsapp_message')) }}" target="_blank" rel="noopener" class="font-medium text-olive-700 underline underline-offset-2">WhatsApp</a>
        </p>
    </div>
</div>
