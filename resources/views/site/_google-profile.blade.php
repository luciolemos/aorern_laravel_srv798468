{{--
    Kit do Perfil da Empresa no Google (página Identidade visual → Arquivos): capa, logo, textos prontos
    para copiar (resources/js/app.js, data-copy) e o passo a passo. Roteiro completo: docs/perfil-google.md.
    Decisões da Diretoria: sem endereço (área de atendimento), atendimento de segunda a sexta, das 8h às 17h.
--}}
@php
    $whatsapp = config('site.contact.whatsapp');
    $profileTexts = [
    ['Nome', 'AORE/RN - '.config('site.name')],
    ['Categoria principal', 'Organização sem fins lucrativos'],
    ['Categorias adicionais', "Associação ou organização\nOrganização de veteranos"],
    ['Descrição (até 750 caracteres)', 'A AORE/RN, Associação dos Oficiais da Reserva do Exército do Rio Grande do Norte, congrega os oficiais R/2 formados pelo NPOR do 16º Batalhão de Infantaria Motorizado, em Natal. Fundada em 10 de dezembro de 1993 e filiada ao Conselho Nacional de Oficiais da Reserva (CNOR), é uma entidade civil sem fins lucrativos que preserva as tradições militares, fortalece a camaradagem entre as turmas do NPOR e promove a valorização cívica dos oficiais da reserva. Pelo portal, o oficial formado no NPOR pede a filiação e acompanha o pedido; o associado tem carteirinha digital, o carômetro da turma e as notícias da associação. Atendimento pela secretaria, no WhatsApp e no e-mail.'],
    ['Serviços', "Filiação de oficiais R/2 formados no NPOR do 16º BI Mtz\nCarteirinha digital do associado\nEncontros e solenidades das turmas do NPOR\nPreservação da memória e das tradições militares"],
    ['Site', 'https://aorern.org/?utm_source=google&utm_medium=perfil-empresa'],
    ['WhatsApp (conversa)', 'https://wa.me/'.$whatsapp.'?text='.rawurlencode('Olá! Vi a AORE/RN no Google e gostaria de mais informações.')],
    ['Telefone', config('site.contact.phone_display')],
    ['Horário', 'Segunda a sexta, das 8h às 17h'],
    ['Área de atendimento', "Natal\nRio Grande do Norte"],
    ];
@endphp
<div id="perfil-google" class="mt-8 scroll-mt-24 card p-6 sm:p-8">
    <p class="font-mono text-xs tracking-[0.25em] text-gold-600 uppercase">// Perfil da Empresa no Google</p>
    <p class="mt-2 font-display text-2xl font-bold tracking-[0.06em] text-olive-950 uppercase">Busca e Google Maps</p>
    <p class="mt-2 max-w-2xl text-sm text-stone-600">Imagens e textos prontos para o perfil da AORE/RN no Google, o quadro que aparece ao lado da busca e no Maps. Cada texto tem o botão <strong>Copiar</strong>.</p>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-[3fr_1fr]">
        <figure class="flex flex-col">
            <a href="{{ asset('images/brand/google/aorern-capa-google-2048x1152.jpg') }}" download class="block ring-1 ring-olive-950/10 transition hover:ring-gold-500">
                <img src="{{ asset('images/brand/google/aorern-capa-google-2048x1152.jpg') }}" alt="Capa do Perfil da Empresa no Google" class="aspect-video w-full object-cover" loading="lazy">
            </a>
            <figcaption class="mt-2 flex flex-wrap items-center justify-between gap-3">
                <span class="font-mono text-xs tracking-wider text-stone-500 uppercase">Capa · 2048 × 1152 · JPG · tudo no miolo, porque o Google corta</span>
                <a href="{{ asset('images/brand/google/aorern-capa-google-2048x1152.jpg') }}" download class="btn-gold px-4 py-2 text-sm">@svg('heroicon-o-arrow-down-tray', 'size-4') Baixar capa</a>
            </figcaption>
        </figure>
        <figure class="flex flex-col">
            <a href="{{ asset('images/brand/kit/05-redes-sociais/aorern-avatar-monograma-1080px.png') }}" download class="flex flex-1 items-center justify-center border border-sand-200 bg-sand-50 p-6 transition hover:border-gold-500">
                <img src="{{ asset('images/brand/kit/05-redes-sociais/aorern-avatar-monograma-1080px.png') }}" alt="Logo do perfil: o ícone da AORE/RN" class="size-28 rounded-full" loading="lazy">
            </a>
            <figcaption class="mt-2 flex flex-wrap items-center justify-between gap-3">
                <span class="font-mono text-xs tracking-wider text-stone-500 uppercase">Logo · 1080 px</span>
                <a href="{{ asset('images/brand/kit/05-redes-sociais/aorern-avatar-monograma-1080px.png') }}" download class="btn-outline px-4 py-2 text-sm">@svg('heroicon-o-arrow-down-tray', 'size-4') Baixar</a>
            </figcaption>
        </figure>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-3 md:grid-cols-2">
        @foreach ($profileTexts as $i => [$label, $text])
            <div @class(['min-w-0 border border-sand-200 bg-sand-50/60 p-4', 'md:col-span-2' => mb_strlen($text) > 120])>
                <div class="flex items-center justify-between gap-3">
                    <span class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">{{ $label }}</span>
                    <button type="button" data-copy="#perfil-google-{{ $i }}" class="cursor-pointer font-mono text-xs tracking-wider text-olive-700 uppercase hover:text-gold-600">Copiar</button>
                </div>
                <p id="perfil-google-{{ $i }}" class="mt-2 text-sm wrap-anywhere whitespace-pre-line text-stone-700">{{ $text }}</p>
            </div>
        @endforeach
    </div>

    <ol class="mt-8 grid list-decimal gap-2 pl-5 text-sm text-stone-700 marker:font-mono marker:text-gold-600">
        <li>Em <strong>business.google.com</strong>, com a conta Google da associação, crie o perfil com o <strong>Nome</strong> acima. Não acrescente palavras ao nome: o Google suspende perfis assim.</li>
        <li>Quando perguntar se há um local que os clientes podem visitar, responda <strong>Não</strong> e informe a <strong>área de atendimento</strong>. O endereço da sede não aparece.</li>
        <li>Preencha categorias, telefone, site e horário. Em <strong>Editar perfil → Sobre</strong>, cole a descrição; em <strong>Serviços</strong>, um serviço por linha; em <strong>Contato → Chat</strong> (ou WhatsApp), o link de conversa.</li>
        <li>Em <strong>Fotos</strong>, envie o logo, a capa e fotos reais de encontros e solenidades (da Galeria, sem rostos de quem não autorizou). Uma foto pode ficar "em análise" por alguns dias.</li>
        <li>Conclua a <strong>verificação</strong> que o Google pedir (vídeo, telefone ou e-mail). Até lá o perfil não aparece.</li>
        <li>Depois, em <strong>Pedir avaliações</strong>, copie o link e mande no grupo das turmas: avaliações fazem o perfil aparecer mais.</li>
    </ol>
</div>
