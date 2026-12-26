{{--
    Gerador da assinatura de e-mail (página Identidade visual → Arquivos). A pessoa preenche nome, cargo,
    e-mail, Instagram e celular (com a máscara de telefone); a prévia é a própria assinatura (tabela com estilos em linha, que o Gmail aceita),
    copiada como HTML pelo botão (resources/js/app.js, data-signature). A marca vai como PNG: o Gmail não mostra SVG.
--}}
<div id="assinatura" data-signature class="mt-8 scroll-mt-24 card p-6 sm:p-8">
    <p class="font-mono text-xs tracking-[0.25em] text-gold-600 uppercase">// Assinatura de e-mail</p>
    <p class="mt-2 font-display text-2xl font-bold tracking-[0.06em] text-olive-950 uppercase">Monte a sua e cole no Gmail</p>
    <p class="mt-2 max-w-2xl text-sm text-stone-600">Para a diretoria, a secretaria e quem escreve em nome da AORE/RN. Preencha, confira a prévia e clique em <strong>Copiar assinatura</strong>. Nada do que você digita sai do seu navegador.</p>

    <div class="mt-6 grid gap-8 lg:grid-cols-2">
        <div class="grid content-start gap-4">
            <label class="block">
                <span class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Nome</span>
                <input type="text" data-signature-field="name" value="Cap João da SILVA" maxlength="60" autocomplete="off" class="form-input mt-1">
            </label>
            <label class="block">
                <span class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Cargo ou função</span>
                <input type="text" data-signature-field="role" value="Secretário" maxlength="60" autocomplete="off" class="form-input mt-1">
            </label>
            <label class="block">
                <span class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">E-mail</span>
                <input type="email" data-signature-field="email" value="{{ config('site.contact.email') }}" maxlength="80" autocomplete="off" class="form-input mt-1">
            </label>
            <label class="block">
                <span class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Instagram <span class="font-normal tracking-normal text-stone-500 normal-case">(opcional)</span></span>
                <input type="text" data-signature-field="instagram" value="{{ config('site.contact.instagram_handle') }}" placeholder="@usuario" maxlength="80" autocomplete="off" class="form-input mt-1">
            </label>
            <label class="block">
                <span class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Celular <span class="font-normal tracking-normal text-stone-500 normal-case">(opcional)</span></span>
                <input type="tel" data-signature-field="phone" data-mask="phone" inputmode="tel" value="" placeholder="(84) 90000-0000" maxlength="20" autocomplete="off" class="form-input mt-1">
            </label>
        </div>

        <div>
            <p class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Prévia</p>
            <div class="mt-1 border border-sand-200 bg-white p-5">
                <div data-signature-preview>
                    <table cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse; font-family: Arial, Helvetica, sans-serif; font-size: 13px; line-height: 1.45; color: #14180c;">
                        <tr>
                            <td style="padding: 0 0 8px 0;">
                                <strong data-signature-out="name" style="font-size: 14px; color: #14180c;">Cap João da SILVA</strong><br>
                                <span data-signature-out="role" style="color: #435325;">Secretário</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="border-top: 2px solid #c9a227; padding: 10px 0 8px 0;">
                                <a href="{{ url('/') }}" style="text-decoration: none;"><img src="{{ asset('images/brand/email/aorern-email-cabecalho-nominal.png') }}" width="200" height="61" alt="AORE/RN · Associação dos Oficiais da Reserva do Exército · Rio Grande do Norte" style="display: block; border: 0; width: 200px; height: 61px;"></a>
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 12px; color: #5b5646;">
                                <a href="{{ url('/') }}" style="color: #435325; text-decoration: none;">{{ parse_url(url('/'), PHP_URL_HOST) }}</a><br>
                                <a data-signature-out="email" href="mailto:{{ config('site.contact.email') }}" style="color: #435325; text-decoration: none;">{{ config('site.contact.email') }}</a><span data-signature-line="instagram"><br><a data-signature-out="instagram" href="{{ config('site.contact.instagram') }}" style="color: #435325; text-decoration: none;">Instagram {{ config('site.contact.instagram_handle') }}</a></span><span data-signature-line="phone" hidden><br>Cel. <span data-signature-out="phone"></span></span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <button type="button" data-signature-copy class="btn-primary">@svg('heroicon-o-clipboard-document', 'size-4') Copiar assinatura</button>
                <span data-signature-status class="text-sm text-olive-700" aria-live="polite"></span>
            </div>
            <ol class="mt-4 list-decimal space-y-1 pl-5 text-sm text-stone-600">
                <li>No Gmail, abra <strong>Configurações</strong> (a engrenagem) → <strong>Ver todas as configurações</strong>.</li>
                <li>Na aba <strong>Geral</strong>, em <strong>Assinatura</strong>, crie uma nova e cole (Ctrl+V).</li>
                <li>Escolha-a nos "Padrões de assinatura" e clique em <strong>Salvar alterações</strong>, no fim da página.</li>
            </ol>
        </div>
    </div>
</div>
