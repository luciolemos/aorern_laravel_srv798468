@php
    $states = array_combine(config('site.states'), config('site.states'));
    $ranks = array_combine(config('site.ranks'), config('site.ranks'));
    $branches = array_combine(config('site.branches'), config('site.branches'));
    $situations = array_combine(config('site.military_situations'), config('site.military_situations'));
    $years = collect(range((int) date('Y'), 1940))->mapWithKeys(fn ($y) => [$y => $y])->all();
@endphp
<x-layouts.site title="Solicitar filiação" description="Formulário de filiação à AORE/RN para oficiais da reserva formados pelo NPOR do 16º BI Mtz.">
    <x-page-header title="Solicitar filiação" kicker="Filie-se" :crumbs="['Filiação' => null]"
        lead="Exclusivo para oficiais e ex-alunos formados pelo NPOR do 16º Batalhão de Infantaria Motorizado (Natal/RN). Preencha seus dados e envie os documentos: a secretaria analisa e responde por e-mail." />

    <section class="container-site mt-10 max-w-5xl">
        <ol class="grid gap-3 text-sm sm:grid-cols-3">
            @foreach (['Envie o pedido com seus dados e documentos.', 'A secretaria analisa e pode pedir complementação.', 'Aprovado, você entra na área do associado.'] as $i => $step)
                <li class="flex items-start gap-3 rounded-lg bg-olive-50 p-4 text-olive-900">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-olive-600 font-display text-sm font-semibold text-white">{{ $i + 1 }}</span>{{ $step }}
                </li>
            @endforeach
        </ol>

        @if ($errors->any())
            <div class="mt-8 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <p class="font-semibold">Confira os campos destacados ({{ $errors->count() }}).</p>
                <p class="mt-1">Por segurança, foto, documentos e senha precisam ser enviados de novo.</p>
            </div>
        @endif

        <form method="post" action="{{ route('membership.store') }}" enctype="multipart/form-data" class="mt-8 space-y-8">
            @csrf
            <div class="hidden" aria-hidden="true"><label>Não preencha <input name="website" tabindex="-1" autocomplete="off"></label></div>

            <fieldset class="card p-6 sm:p-8">
                <legend class="float-left mb-6 w-full font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">Dados pessoais</legend>
                <div class="clear-both grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <x-field name="name" label="Nome completo" data-uppercase autocapitalize="characters" required span="sm:col-span-2" autocomplete="name" maxlength="160" />
                    <x-field name="birth_date" label="Data de nascimento" type="date" required />
                    <x-field name="cpf" label="CPF" required data-mask="cpf" inputmode="numeric" placeholder="000.000.000-00" />
                    <x-field name="rg" label="RG" required maxlength="40" />
                    <x-field name="phone" label="Celular (WhatsApp)" required data-mask="phone" inputmode="tel" autocomplete="tel" placeholder="(84) 99999-9999" />
                    <x-field name="birth_state" label="UF de nascimento" required :options="$states" value="RN" data-cities-source="f-birth_city" :data-cities-url="route('membership.cities', '__UF__')" />
                    <x-field name="birth_city" label="Cidade de nascimento" required :options="[]" :data-selected="old('birth_city')" />
                    <x-field name="mother_name" label="Nome da mãe" data-uppercase autocapitalize="characters" maxlength="160" />
                    <x-field name="father_name" label="Nome do pai" data-uppercase autocapitalize="characters" maxlength="160" />
                </div>
            </fieldset>

            <fieldset class="card p-6 sm:p-8">
                <legend class="float-left mb-2 w-full font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">Plano de chamada</legend>
                <p class="clear-both mb-6 text-sm text-stone-600">Onde você mora hoje. Facultativo.</p>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div>
                        <x-field name="postal_code" label="CEP" data-mask="cep" data-cep-lookup inputmode="numeric" autocomplete="postal-code" placeholder="00000-000" />
                        <p data-cep-status class="mt-1 text-xs text-stone-500">Digite o CEP para preencher o endereço.</p>
                    </div>
                    <x-field name="street" label="Logradouro" span="lg:col-span-2" autocomplete="address-line1" maxlength="160" placeholder="Rua, avenida, travessa…" />
                    <x-field name="address_number" label="Número" maxlength="20" placeholder="Ex.: 120 ou s/n" />
                    <x-field name="address_complement" label="Complemento" autocomplete="address-line2" maxlength="80" placeholder="Apartamento, bloco…" />
                    <x-field name="district" label="Bairro" maxlength="100" />
                    <x-field name="state" label="UF" :options="$states" data-cities-source="f-city" :data-cities-url="route('membership.cities', '__UF__')" />
                    <x-field name="city" label="Cidade" :options="[]" :data-selected="old('city')" />
                </div>
            </fieldset>

            <fieldset class="card p-6 sm:p-8">
                <legend class="float-left mb-6 w-full font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">Dados da formação (NPOR do 16º BI Mtz)</legend>
                <div class="clear-both mb-6 border-l-4 border-gold-500 bg-sand-50 p-4">
                    <label class="flex gap-3 text-sm text-stone-700">
                        <input type="checkbox" name="npor_16bi" value="1" required class="mt-0.5 size-4 rounded-sm border-stone-300 text-olive-600" @checked(old('npor_16bi'))>
                        <span><strong class="text-olive-900">Declaro que me formei no NPOR do 16º Batalhão de Infantaria Motorizado</strong> (16º BI Mtz, Natal/RN). A filiação à AORE/RN é exclusiva para os formados nesse núcleo.</span>
                    </label>
                    @error('npor_16bi')<p class="form-error">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <x-field name="npor_year" label="Ano de formação no NPOR" required :options="$years" />
                    <x-field name="npor_class" label="Turma" maxlength="80" hint="Opcional. Ex.: Turma Correia Lima" />
                    <x-field name="military_number" label="Número (de aluno)" required maxlength="3" inputmode="numeric" pattern="[0-9]{1,3}" hint="Com o ano do NPOR, forma a sua matrícula (ex.: 2010-10)." />
                    <x-field name="rank" label="Posto/graduação" required :options="$ranks" :value="config('site.default_rank')" />
                    <x-field name="war_name" label="Nome de guerra" data-uppercase autocapitalize="characters" hint="Como no NPOR, por exemplo L. LEMOS." required maxlength="60" />
                    <x-field name="branch" label="Arma/quadro/serviço" required :options="$branches" value="Infantaria" />
                    <x-field name="military_situation" label="Situação militar atual" required :options="$situations" :value="array_key_first($situations)" span="sm:col-span-2 lg:col-span-3" hint="Reserva de 2ª Classe: declarado Aspirante a Oficial e licenciado ao fim do NPOR. OCT: convocado pelo Exército. Outra situação: explique em Observações, no fim do formulário." />
                </div>
            </fieldset>

            <fieldset class="card p-6 sm:p-8">
                <legend class="float-left mb-6 w-full font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">Foto e documentos</legend>
                <div class="clear-both grid gap-5 sm:grid-cols-2">
                    <x-field name="photo" label="Foto de rosto" type="file" required accept="image/jpeg,image/png,image/webp" data-image-preview data-max-mb="4" hint="JPG, PNG ou WebP, até 4 MB. Usada na carteirinha: rosto de frente, fundo neutro." />
                    <x-field name="npor_proof[]" label="Comprovante de conclusão do NPOR" type="file" required multiple accept="application/pdf,image/jpeg,image/png,image/webp" hint="Certificado de Declaração de Aspirante a Oficial, diploma do NPOR ou Certidão de Situação Militar. O CAM não serve. PDF ou imagem, até 8 MB (até 4 arquivos, se tiver frente e verso)." />
                    <x-field name="identity[]" label="Documento de identidade (opcional)" type="file" multiple accept="application/pdf,image/jpeg,image/png,image/webp" hint="RG ou CNH. PDF ou imagem, até 8 MB (até 2 arquivos)." />
                    <x-field name="applicant_notes" label="Observações" type="textarea" span="sm:col-span-2" maxlength="2000" hint="Opcional. Algo que a secretaria deva saber." />
                </div>
            </fieldset>

            {{-- Anuidade (Estatuto Social, Art. 11, 18 e 46, f): o candidato declara ciência; o pagamento é combinado com a secretaria. --}}
            <fieldset class="card p-6 sm:p-8">
                <legend class="float-left mb-4 w-full font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">Anuidade</legend>
                <div class="clear-both grid gap-3 text-sm text-stone-700 sm:grid-cols-3">
                    <div class="border border-sand-300 bg-sand-50/60 p-4">
                        <p class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Valor</p>
                        <p class="mt-1 font-semibold">{{ \App\Enums\AnnualFee::amountText() }}</p>
                    </div>
                    <div class="border border-sand-300 bg-sand-50/60 p-4">
                        <p class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Vencimento</p>
                        <p class="mt-1 font-semibold">31 de março de cada ano</p>
                    </div>
                    <div class="border border-sand-300 bg-sand-50/60 p-4">
                        <p class="font-display text-xs font-semibold tracking-[0.12em] text-olive-900 uppercase">Pagamento</p>
                        <p class="mt-1 font-semibold">Pela área do associado, após a aprovação</p>
                    </div>
                </div>
                <p class="mt-4 text-sm text-stone-600">Pelo estatuto, o sócio efetivo vota, é votado e participa das assembleias estando em dia com a anuidade. Quem não paga até 31 de março é suspenso e, com duas anuidades seguidas em aberto, afastado. Quem se filia depois de 31 de março tem 30 dias, a contar da aprovação, para pagar a anuidade do ano.</p>
                <label class="mt-4 flex gap-3 text-sm text-stone-700">
                    <input type="checkbox" name="annual_fee" value="1" required class="mt-0.5 size-4 rounded border-stone-300 text-olive-600" @checked(old('annual_fee'))>
                    <span>Estou ciente da anuidade da AORE/RN e das regras do <a class="text-olive-700 underline" href="{{ route('terms') }}#anuidade" target="_blank">estatuto</a> sobre o pagamento.<span class="text-red-700" aria-hidden="true"> *</span></span>
                </label>
                @error('annual_fee')<p class="form-error">{{ $message }}</p>@enderror
            </fieldset>

            <fieldset class="card p-6 sm:p-8">
                <legend class="float-left mb-6 w-full font-display text-xl font-semibold tracking-wider text-olive-900 uppercase">Acesso</legend>
                <div class="clear-both grid gap-5 sm:grid-cols-3">
                    <x-field name="email" label="E-mail" type="email" required autocomplete="email" hint="A resposta e o login vão para este e-mail." />
                    <x-field name="password" label="Senha" type="password" required autocomplete="new-password" hint="Mínimo de 8 caracteres, com letras e números." />
                    <x-field name="password_confirmation" label="Confirme a senha" type="password" required autocomplete="new-password" />
                </div>
                <p class="mt-4 text-sm text-stone-500">A conta só é ativada se a filiação for aprovada.</p>
            </fieldset>

            <div class="card p-6 sm:p-8">
                <label class="flex gap-3 text-sm text-stone-700">
                    <input type="checkbox" name="terms" value="1" required class="mt-0.5 size-4 rounded border-stone-300 text-olive-600" @checked(old('terms'))>
                    <span>Declaro que as informações são verdadeiras, aceito o estatuto e os <a class="text-olive-700 underline" href="{{ route('terms') }}" target="_blank">termos de adesão</a> da AORE/RN e autorizo o tratamento dos meus dados para fins de filiação, conforme a <a class="text-olive-700 underline" href="{{ route('privacy') }}" target="_blank">política de privacidade</a>.</span>
                </label>
                @error('terms')<p class="form-error">{{ $message }}</p>@enderror
                <button class="btn-primary mt-6 w-full py-3 text-base sm:w-auto sm:px-10">Enviar solicitação</button>
            </div>
        </form>
    </section>
</x-layouts.site>
