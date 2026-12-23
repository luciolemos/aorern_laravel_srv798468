{{-- Banner de cookies (LGPD). Controlado por resources/js/analytics.js: aparece até o visitante escolher;
     o botão "Cookies" do rodapé o reabre. No computador fica à esquerda, longe do botão do Guardião. --}}
<div data-consent hidden role="dialog" aria-live="polite" aria-labelledby="consent-title"
    class="fixed print:hidden inset-x-3 bottom-3 z-50 border-l-4 border-gold-500 bg-olive-950 p-5 text-sand-200 shadow-2xl shadow-black/40 ring-1 ring-white/10 sm:inset-x-auto sm:bottom-6 sm:left-6 sm:max-w-lg">
    <p id="consent-title" class="font-mono text-xs tracking-[0.2em] text-gold-400 uppercase">// Cookies de medição</p>
    <p class="mt-2 text-sm leading-relaxed">
        A AORE/RN conta as visitas ao portal pelo Google Analytics para melhorar as páginas. Só com a sua permissão,
        sem anúncios e sem ligar aos dados de cadastro.
        <a href="{{ route('privacy') }}#cookies" class="text-gold-300 underline underline-offset-2 hover:text-white">Política de Privacidade</a>
    </p>
    <div class="mt-4 flex gap-2">
        <button type="button" class="btn-ghost-light flex-1 cursor-pointer" data-consent-choice="denied">Recusar</button>
        <button type="button" class="btn-gold flex-1 cursor-pointer" data-consent-choice="granted">Aceitar</button>
    </div>
</div>
