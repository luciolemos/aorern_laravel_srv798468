@php use App\Enums\ApplicationStatus; @endphp
<x-layouts.site title="Acompanhar filiação">
    <x-page-header title="Acompanhar filiação" kicker="Filie-se" :crumbs="['Filiação' => route('membership.create'), 'Acompanhar' => null]" />

    <section class="container-site mt-10 max-w-3xl">
        @if ($application)
            @php($s = $application->status)
            <div class="card overflow-hidden">
                <div @class(['flex items-center gap-4 p-6 text-white', 'bg-gold-600' => $s === ApplicationStatus::Pendente, 'bg-blau-600' => $s === ApplicationStatus::Complementacao, 'bg-olive-600' => $s === ApplicationStatus::Aprovada, 'bg-red-700' => $s === ApplicationStatus::Rejeitada])>
                    @svg('heroicon-'.$s->getIcon()->value, 'size-10')
                    <div>
                        <p class="text-sm opacity-80">Pedido de {{ $application->name }}</p>
                        <p class="font-display text-2xl font-semibold tracking-wide uppercase">{{ $s->getLabel() }}</p>
                    </div>
                </div>
                <div class="space-y-4 p-6 text-stone-700">
                    <p class="text-sm text-stone-500">Enviado em {{ $application->created_at->format('d/m/Y \à\s H:i') }}@if ($application->reviewed_at) · última análise em {{ $application->reviewed_at->format('d/m/Y') }}@endif</p>

                    @switch($s)
                        @case(ApplicationStatus::Pendente)
                            <p>Seu pedido está na fila da secretaria. Você receberá a resposta em <strong>{{ $application->email }}</strong>.</p>
                            @break
                        @case(ApplicationStatus::Aprovada)
                            <p>Bem-vindo à AORE/RN! Entre na área do associado com seu e-mail e a senha escolhida no pedido.</p>
                            <a href="{{ route('login') }}" class="btn-primary">Entrar na área do associado</a>
                            @break
                        @case(ApplicationStatus::Rejeitada)
                            <p>A diretoria não pôde aprovar este pedido.</p>
                            @break
                    @endswitch

                    @if ($application->admin_notes)
                        <div class="rounded-lg border-l-4 border-olive-600 bg-olive-50 p-4">
                            <p class="text-xs font-semibold tracking-wider text-olive-700 uppercase">Mensagem da secretaria</p>
                            <p class="mt-1 whitespace-pre-line">{{ $application->admin_notes }}</p>
                        </div>
                    @endif

                    @if ($s === ApplicationStatus::Complementacao)
                        <form method="post" action="{{ route('membership.complement') }}" enctype="multipart/form-data" class="grid gap-4 border-t border-stone-200 pt-6">
                            @csrf
                            <h2 class="font-display text-xl font-semibold tracking-wide text-olive-900 uppercase">Enviar complementação</h2>
                            <x-field name="note" label="Sua resposta" type="textarea" maxlength="2000" rows="4" />
                            <x-field name="documents[]" label="Novos documentos (opcional)" type="file" multiple accept="application/pdf,image/jpeg,image/png,image/webp" hint="PDF ou imagem, até 8 MB cada." />
                            <div><button class="btn-primary">Enviar complementação</button></div>
                        </form>
                    @endif
                </div>
            </div>
            <p class="mt-6 text-center text-sm text-stone-500">Não é o seu pedido? Consulte outro abaixo.</p>
        @endif

        <form method="post" action="{{ route('membership.lookup') }}" class="card mt-6 grid gap-5 p-6 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
            @csrf
            <x-field name="email" label="E-mail do pedido" type="email" required autocomplete="email" />
            <x-field name="cpf" label="CPF" required data-mask="cpf" inputmode="numeric" />
            <button class="btn-primary h-10">Consultar</button>
        </form>
        <p class="mt-4 text-center text-sm text-stone-500">Ainda não pediu? <a href="{{ route('membership.create') }}" class="font-semibold text-olive-700 hover:underline">Solicite sua filiação</a>.</p>
    </section>
</x-layouts.site>
