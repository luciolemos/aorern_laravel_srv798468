<?php

namespace App\Filament\Resources\Members;

use App\Enums\DigitalCardStatus;
use App\Enums\FeeStanding;
use App\Enums\MemberCategory;
use App\Enums\MemberStatus;
use App\Filament\Concerns\ManagersWrite;
use App\Filament\Concerns\UploadsImages;
use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Models\Member;
use App\Support\Address;
use App\Support\Municipalities;
use Filament\Schemas\Components\Utilities\Set;
use App\Support\Cpf;
use App\Support\Phone;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\Rules\Unique;
use UnitEnum;

class MemberResource extends Resource
{
    use ManagersWrite, UploadsImages;

    protected static ?string $model = Member::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Associados';

    protected static ?string $modelLabel = 'associado';

    protected static ?string $pluralModelLabel = 'associados';

    protected static ?string $slug = 'associados';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'name';

    /** "Imprimir ficha cadastral": fichas em branco para a secretaria colher os dados à mão (efetivo e honorário). */
    public static function printFormsAction(): ActionGroup
    {
        return ActionGroup::make([
            Action::make('memberForm')->label('Sócio efetivo')->icon(Heroicon::OutlinedDocumentText)
                ->tooltip('Formados pelo NPOR do 16º BI Mtz: os mesmos campos do formulário de filiação')
                ->url(route('panel.member-form'), shouldOpenInNewTab: true),
            Action::make('honoraryMemberForm')->label('Sócio honorário')->icon(Heroicon::OutlinedStar)
                ->tooltip('Honorários natos pelo cargo ou aprovados em assembleia (Estatuto, Art. 8)')
                ->url(route('panel.member-form.honorary'), shouldOpenInNewTab: true),
        ])->label('Imprimir ficha cadastral')->icon(Heroicon::OutlinedPrinter)->color('gray')->button();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'war_name', 'registration', 'cpf', 'email'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)->columnSpan(2)->schema([
                    Section::make('Dados pessoais')
                        ->columns(2)
                        ->schema([
                            TextInput::make('name')->label('Nome completo')->required()->maxLength(160)->extraInputAttributes(['class' => 'uppercase', 'autocapitalize' => 'characters'])->columnSpanFull(),
                            TextInput::make('cpf')->label('CPF')->required()->mask('999.999.999-99')
                                ->formatStateUsing(fn (?string $state) => Cpf::format($state))
                                ->dehydrateStateUsing(fn (?string $state) => Cpf::digits($state))
                                ->rule(fn () => function (string $attribute, $value, \Closure $fail) {
                                    if (! Cpf::isValid($value)) {
                                        $fail('CPF inválido.');
                                    }
                                })
                                ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, $state) => $rule->where('cpf', Cpf::digits($state))),
                            DatePicker::make('birth_date')->label('Nascimento'),
                            Select::make('birth_state')->label('UF de nascimento')->options(array_combine(config('site.states'), config('site.states')))->searchable()
                                ->live()->afterStateUpdated(fn (Set $set) => $set('birth_city', null)),
                            Select::make('birth_city')->label('Cidade de nascimento')->searchable()
                                ->options(fn (Get $get, ?string $state) => Municipalities::options($get('birth_state'), $state))
                                ->disabled(fn (Get $get) => blank($get('birth_state')))->placeholder(fn (Get $get) => blank($get('birth_state')) ? 'Escolha a UF primeiro' : 'Selecione a cidade'),
                            TextInput::make('rg')->label('RG')->maxLength(40),
                            TextInput::make('email')->label('E-mail')->email()->maxLength(160),
                            TextInput::make('phone')->label('Telefone')->tel()->mask('(99) 99999-9999')->maxLength(20),
                            TextInput::make('mother_name')->label('Nome da mãe')->maxLength(160)->extraInputAttributes(['class' => 'uppercase', 'autocapitalize' => 'characters']),
                            TextInput::make('father_name')->label('Nome do pai')->maxLength(160)->extraInputAttributes(['class' => 'uppercase', 'autocapitalize' => 'characters']),
                        ]),
                    Section::make('Plano de chamada')
                        ->description('Onde o associado mora hoje. Facultativo.')
                        ->columns(6)
                        ->schema([
                            TextInput::make('postal_code')->label('CEP')->mask('99999-999')->columnSpan(2)
                                ->formatStateUsing(fn (?string $state) => Address::formatCep($state))
                                ->dehydrateStateUsing(fn (?string $state) => Address::cepDigits($state))
                                ->rule('regex:/^\d{5}-?\d{3}$/')->validationMessages(['regex' => 'CEP com 8 dígitos.'])
                                ->helperText('Ao sair do campo, o endereço é preenchido pelo CEP.')
                                ->live(onBlur: true)
                                ->afterStateUpdated(function (?string $state, Set $set) {
                                    foreach (Address::lookup($state) ?? [] as $field => $value) {
                                        if ($value) {
                                            $set($field, $value);
                                        }
                                    }
                                }),
                            TextInput::make('street')->label('Logradouro')->maxLength(160)->columnSpan(4),
                            TextInput::make('address_number')->label('Número')->maxLength(20)->columnSpan(2),
                            TextInput::make('address_complement')->label('Complemento')->maxLength(80)->columnSpan(2),
                            TextInput::make('district')->label('Bairro')->maxLength(100)->columnSpan(2),
                            Select::make('state')->label('UF')->options(array_combine(config('site.states'), config('site.states')))->searchable()->columnSpan(2)
                                ->live()->afterStateUpdated(fn (Set $set) => $set('city', null)),
                            Select::make('city')->label('Cidade')->searchable()->columnSpan(4)
                                ->options(fn (Get $get, ?string $state) => Municipalities::options($get('state'), $state))
                                ->disabled(fn (Get $get) => blank($get('state')))->placeholder(fn (Get $get) => blank($get('state')) ? 'Escolha a UF primeiro' : 'Selecione a cidade'),
                        ]),
                    Section::make('Dados da formação (NPOR)')
                        ->columns(3)
                        ->schema([
                            TextInput::make('npor_year')->label('Ano do NPOR')->numeric()->minValue(1940)->maxValue((int) date('Y'))->length(4)
                                ->live(onBlur: true),
                            TextInput::make('npor_class')->label('Turma')->maxLength(80),
                            TextInput::make('military_number')->label('Número de aluno')
                                ->regex('/^\d{1,3}$/')->validationMessages(['regex' => 'Só o número de aluno, com até 3 dígitos (ex.: 10).'])
                                ->extraInputAttributes(['inputmode' => 'numeric'])->live(onBlur: true),
                            Select::make('rank')->label('Posto/graduação')->options(array_combine(config('site.ranks'), config('site.ranks')))->searchable(),
                            TextInput::make('war_name')->label('Nome de guerra')->maxLength(60)->extraInputAttributes(['class' => 'uppercase', 'autocapitalize' => 'characters']),
                            Select::make('branch')->label('Arma/quadro/serviço')->options(array_combine(config('site.branches'), config('site.branches')))->searchable(),
                            Select::make('military_situation')->label('Situação militar')->options(array_combine(config('site.military_situations'), config('site.military_situations')))->native(false)->columnSpanFull(),
                        ]),
                    // Os arquivos ficam no pedido de filiação que originou o cadastro; aqui só os links.
                    Section::make('Documentos da filiação')
                        ->visibleOn('edit')
                        ->schema([
                            Placeholder::make('application_documents')->hiddenLabel()
                                ->content(fn (?Member $record) => $record?->application
                                    ? new HtmlString('<p class="mb-2 text-sm text-gray-500">Enviados no pedido de '
                                        .e($record->application->created_at->format('d/m/Y')).'. Cada um abre em nova aba.</p>'
                                        .MembershipApplicationResource::documentLinks($record->application)->toHtml())
                                    : 'Cadastrado pelo painel, sem pedido de filiação pelo site.'),
                        ]),
                ]),
                Grid::make(1)->columnSpan(1)->schema([
                    Section::make('Quadro social')
                        ->schema([
                            static::imageUpload('photo', 'Foto', 'associados')
                                ->avatar()->imageEditor()->imageEditorAspectRatioOptions(['1:1'])
                                ->helperText('Usada na carteirinha. Quadrada, rosto centralizado.'),
                            // Matrícula: nunca digitada. Gerada do ano do NPOR + número de aluno ao salvar o cadastro.
                            Placeholder::make('registration')->label('Matrícula')
                                ->content(fn (?Member $record, Get $get) => $record?->registration
                                    ?? Member::nextRegistration($get('npor_year'), $get('military_number')))
                                ->helperText(fn (?Member $record) => $record
                                    ? 'Gerada do ano do NPOR e do número de aluno. Se eles forem corrigidos, a matrícula é refeita ao salvar.'
                                    : 'Gerada automaticamente do ano do NPOR e do número de aluno (AAAA-NN). Sem esses dados: ASSOC-ano-sequência.'),
                            Select::make('category')->label('Categoria')
                                ->options(fn (?Member $record) => $record?->category?->nextOptions() ?? MemberCategory::statutoryOptions())
                                ->default(MemberCategory::Efetivo->value)
                                // Categoria antiga (Provisório, Veterano): o campo abre vazio para a equipe escolher uma do estatuto.
                                ->afterStateHydrated(function (Select $component, $state) {
                                    $category = $state instanceof MemberCategory ? $state : MemberCategory::tryFrom((string) $state);
                                    if ($category?->isLegacy()) {
                                        $component->state(null);
                                    }
                                })
                                ->helperText(fn (?Member $record) => $record?->category?->isLegacy()
                                    ? 'Este cadastro estava como '.$record->category->getLabel().', categoria que não existe no estatuto. Escolha uma das categorias do estatuto.'
                                    : 'Efetivo só pode ir para honorário, fundador ou benemérito; aluno só para efetivo. As demais são definitivas.')
                                ->required()->native(false)->live(),
                            // Anuidade pelo estatuto: vem da categoria (MemberCategory::annualFee). Os pagamentos vêm no financeiro.
                            Placeholder::make('annual_fee')->label('Anuidade')
                                ->content(function (Get $get, ?Member $record) {
                                    $category = $get('category') instanceof MemberCategory ? $get('category') : MemberCategory::tryFrom((string) $get('category'));
                                    $status = $get('status') instanceof MemberStatus ? $get('status') : MemberStatus::tryFrom((string) $get('status'));
                                    if ($status && $status !== MemberStatus::Ativo) {
                                        return static::inactiveFee($status, $record?->status === $status ? $record->status_since : null)['tooltip'];
                                    }
                                    $text = $category ? $category->annualFee()->getLabel().'. '.$category->annualFee()->description() : '—';
                                    // Situação dos pagamentos (Anuidades, abaixo): só para a categoria gravada.
                                    $situation = $record && $record->category === $category ? $record->feeSituation() : null;

                                    return $situation ? $text.' Situação: '.$situation->standing->getLabel().'. '.$situation->summary() : $text;
                                }),
                            Select::make('status')->label('Situação')->options(MemberStatus::class)
                                ->default(MemberStatus::Ativo->value)->required()->native(false)->live(),
                            DatePicker::make('status_since')->label('Na situação atual desde')
                                ->helperText('Preenchida com a data de hoje quando a situação muda. Corrija se foi em outro dia: é a data em que a anuidade começa ou deixa de ser cobrada.'),
                            DatePicker::make('joined_on')->label('Associado desde')->default(today()),
                            Placeholder::make('account')->label('Conta de acesso')
                                ->content(fn (?Member $record) => $record?->user
                                    ? "{$record->user->email} ({$record->user->role->getLabel()})"
                                    : 'Sem conta. Use "Criar acesso" no topo da página.')
                                ->visibleOn('edit'),
                            // Consentimento do próprio associado (LGPD): só ele liga ou desliga, na área dele.
                            Placeholder::make('share_with_members')->label('Aparece para os associados')
                                ->content(fn (?Member $record) => $record?->share_with_members
                                    ? 'Sim, desde '.$record->share_with_members_at?->format('d/m/Y').' (aniversariantes, Minha turma e carômetro).'
                                    : 'Não. Só o associado ativa, na área dele.')
                                ->visibleOn('edit'),
                            // Carômetro in memoriam: quem autorizou em vida já aparece; para os outros, só com a família.
                            Toggle::make('memorial_consent')->label('Mostrar no carômetro (in memoriam)')
                                ->helperText(fn (?Member $record) => $record?->share_with_members
                                    ? 'Ele autorizou em vida: já aparece no carômetro, in memoriam.'
                                    : 'Ligue só com o consentimento da família.'.($record?->memorial_consent_at ? ' Registrado em '.$record->memorial_consent_at->format('d/m/Y').'.' : ''))
                                ->disabled(fn (?Member $record) => (bool) $record?->share_with_members)
                                ->visible(fn (Get $get, string $operation) => $operation === 'edit'
                                    && ($get('status') instanceof MemberStatus ? $get('status') : MemberStatus::tryFrom((string) $get('status'))) === MemberStatus::Falecido),
                            Placeholder::make('share_phone_with_members')->label('WhatsApp para os associados')
                                ->content(fn (?Member $record) => $record?->share_phone_with_members
                                    ? 'Sim, desde '.$record->share_phone_with_members_at?->format('d/m/Y').' (ícone do WhatsApp nas listas).'
                                    : 'Não. Só o associado ativa, na área dele.')
                                ->visibleOn('edit'),
                        ]),
                    Section::make('Observações internas')
                        ->schema([
                            Textarea::make('notes')->hiddenLabel()->rows(5)->maxLength(5000),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['latestCard', 'user', 'annualFeePayments']))
            ->columns([
                ImageColumn::make('photo')->label('')->disk('site')->circular()->imageSize(40),
                TextColumn::make('name')->label('Nome')->searchable(['name', 'war_name', 'cpf', 'email'])->sortable()->weight('medium')
                    ->description(fn (Member $record) => trim("{$record->rank} {$record->war_name}")),
                TextColumn::make('registration')->label('Matrícula')->searchable()->sortable()->copyable(),
                // O ano do NPOR já abre a matrícula (2010-10): a coluna fica opcional, e o filtro continua.
                TextColumn::make('npor_year')->label('NPOR')->sortable()->toggleable(isToggledHiddenByDefault: true),
                // Contato: telefone (abre o WhatsApp) e e-mail juntos, para sobrar espaço na lista.
                ViewColumn::make('contact')->label('Contato')->view('filament.columns.member-contact')->toggleable(),
                TextColumn::make('category')->label('Categoria')->badge(),
                TextColumn::make('status')->label('Situação')->badge(),
                // Anuidade obrigatória: a situação (em dia, a vencer, suspenso, afastado); as demais: facultativa ou isento.
                // Ativos: situação dos pagamentos (ou a regra da categoria). Licenciado, desligado e falecido não são cobrados.
                TextColumn::make('annual_fee')->label('Anuidade')->badge()
                    ->state(fn (Member $record) => $record->status !== MemberStatus::Ativo
                        ? static::inactiveFee($record->status, $record->status_since)['label']
                        : ($record->feeSituation()?->standing ?? $record->annualFee()))
                    ->color(fn (Member $record, $state) => $record->status !== MemberStatus::Ativo ? 'gray' : ($state instanceof \Filament\Support\Contracts\HasColor ? $state->getColor() : 'gray'))
                    ->tooltip(fn (Member $record) => $record->status !== MemberStatus::Ativo
                        ? static::inactiveFee($record->status, $record->status_since)['tooltip']
                        : ($record->feeSituation()?->summary() ?? $record->annualFee()->description()))
                    ->toggleable(),
                // Situação da última carteirinha emitida: válida, a vencer (60 dias, o mesmo aviso da área do associado), vencida ou revogada.
                TextColumn::make('card_status')->label('Carteirinha')->badge()
                    ->state(fn (Member $record) => static::cardSummary($record)['label'])
                    ->color(fn (Member $record) => static::cardSummary($record)['color'])
                    ->description(fn (Member $record) => static::cardSummary($record)['detail'])
                    ->tooltip(fn (Member $record) => $record->latestCard ? 'Carteirinha '.$record->latestCard->code : null)
                    ->toggleable(),
                TextColumn::make('user.role')->label('Acesso')->badge()->placeholder('Sem conta')->toggleable(),
                // Opcionais (ícone de colunas). CPF mascarado na lista (LGPD): o completo fica na ficha;
                // a busca por CPF completo continua funcionando.
                TextColumn::make('cpf')->label('CPF')->formatStateUsing(fn (?string $state) => Cpf::mask($state))
                    ->fontFamily('mono')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('branch')->label('Arma')->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('city')->label('Cidade')->formatStateUsing(fn ($state, Member $record) => $record->location())->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('joined_on')->label('Adesão')->date('d/m/Y')->sortable()->placeholder('—')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')->label('Categoria')
                    // As categorias antigas só aparecem no filtro enquanto houver cadastro nelas, para a equipe achá-los.
                    ->options(fn () => MemberCategory::statutoryOptions() + collect(MemberCategory::cases())
                        ->filter(fn (MemberCategory $c) => $c->isLegacy() && Member::query()->where('category', $c->value)->exists())
                        ->mapWithKeys(fn (MemberCategory $c) => [$c->value => $c->getLabel().' (antiga)'])->all()),
                SelectFilter::make('status')->label('Situação')->options(MemberStatus::class)->default(MemberStatus::Ativo->value),
                SelectFilter::make('fee')->label('Anuidade')
                    ->options(collect(FeeStanding::cases())->mapWithKeys(fn (FeeStanding $s) => [$s->value => $s->getLabel()])->all()
                        + ['voters' => 'Com direito a voto (em dia)'])
                    ->query(fn (Builder $query, array $data) => static::filterByFee($query, $data['value'] ?? null)),
                SelectFilter::make('card')->label('Carteirinha')
                    ->options([
                        'valid' => 'Válida',
                        'expiring' => 'Vence em até 60 dias',
                        'expired' => 'Vencida',
                        'revoked' => 'Revogada (sem outra válida)',
                        'none' => 'Sem carteirinha',
                    ])
                    ->query(fn (Builder $query, array $data) => static::filterByCard($query, $data['value'] ?? null)),
                SelectFilter::make('npor_year')->label('Ano do NPOR')
                    ->options(fn () => Member::query()->whereNotNull('npor_year')->distinct()->orderByDesc('npor_year')->pluck('npor_year', 'npor_year')->all()),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    /**
     * Resumo da última carteirinha para a lista: rótulo, cor e data (o número fica na dica).
     *
     * @return array{label: string, color: string, detail: ?string}
     */
    public static function cardSummary(Member $member): array
    {
        $card = $member->latestCard?->setRelation('member', $member);

        if (! $card) {
            return ['label' => 'Sem carteirinha', 'color' => 'gray', 'detail' => null];
        }

        if ($card->status === DigitalCardStatus::Revogada) {
            return ['label' => 'Revogada', 'color' => 'danger', 'detail' => $card->revoked_at ? 'em '.$card->revoked_at->format('d/m/Y') : null];
        }

        $until = $card->valid_until;

        if ($card->effectiveStatus() === DigitalCardStatus::Expirada) {
            return ['label' => 'Vencida', 'color' => 'danger', 'detail' => $until ? 'em '.$until->format('d/m/Y') : null];
        }

        if ($card->effectiveStatus() === DigitalCardStatus::Suspensa) {
            return ['label' => 'Suspensa', 'color' => 'warning', 'detail' => 'anuidade em atraso'];
        }

        if ($until && today()->diffInDays($until, false) <= 60) {
            return ['label' => 'Vence em breve', 'color' => 'warning', 'detail' => 'até '.$until->format('d/m/Y')];
        }

        return ['label' => 'Válida', 'color' => 'success', 'detail' => $until ? 'até '.$until->format('d/m/Y') : 'sem validade'];
    }

    /**
     * Filtro "Anuidade": a situação é calculada (pagamentos confirmados e vencimentos), não está numa coluna;
     * por isso filtra pelos ids calculados entre os associados ativos (a AORE/RN tem poucas centenas).
     */
    /**
     * Anuidade de quem não está ativo: não é cobrada. Falecido: "Não se aplica"; licenciado (afastado
     * a pedido, Art. 14) e desligado: "Sem cobrança", com a data desde quando.
     *
     * @return array{label: string, tooltip: string}
     */
    public static function inactiveFee(MemberStatus $status, ?\Carbon\CarbonInterface $since): array
    {
        $from = $since ? ' desde '.$since->format('d/m/Y') : '';

        return match ($status) {
            MemberStatus::Falecido => ['label' => 'Não se aplica', 'tooltip' => 'Associado falecido: a anuidade não é cobrada.'],
            MemberStatus::Licenciado => ['label' => 'Sem cobrança', 'tooltip' => 'Licenciado'.$from.': a anuidade não é cobrada enquanto estiver afastado (Estatuto, Art. 14). Volta a contar no reingresso.'],
            default => ['label' => 'Sem cobrança', 'tooltip' => 'Desligado'.$from.': a anuidade não é cobrada.'],
        };
    }

    public static function filterByFee(Builder $query, ?string $value): Builder
    {
        if (blank($value)) {
            return $query;
        }

        $ids = Member::query()->where('status', MemberStatus::Ativo)->with('annualFeePayments')->get()
            ->filter(fn (Member $m) => $value === 'voters' ? $m->canVote() : $m->feeSituation()?->standing->value === $value)
            ->modelKeys();

        return $query->whereKey($ids);
    }

    /** Filtro "Carteirinha": olha a carteirinha ativa e, para revogada, a falta de outra ativa. */
    protected static function filterByCard(Builder $query, ?string $value): Builder
    {
        $active = fn ($q) => $q->where('status', DigitalCardStatus::Ativa);
        $limit = today()->addDays(60)->toDateString();
        $today = today()->toDateString();

        return match ($value) {
            'valid' => $query->whereHas('digitalCards', fn ($q) => $active($q)->where(fn ($q) => $q->whereNull('valid_until')->orWhere('valid_until', '>', $limit))),
            'expiring' => $query->whereHas('digitalCards', fn ($q) => $active($q)->whereBetween('valid_until', [$today, $limit])),
            'expired' => $query->whereHas('digitalCards', fn ($q) => $q->where(fn ($q) => $active($q)->where('valid_until', '<', $today))->orWhere('status', DigitalCardStatus::Expirada)),
            'revoked' => $query->whereHas('digitalCards', fn ($q) => $q->where('status', DigitalCardStatus::Revogada))->whereDoesntHave('digitalCards', $active),
            'none' => $query->whereDoesntHave('digitalCards'),
            default => $query,
        };
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\DigitalCardsRelationManager::class,
            RelationManagers\AnnualFeePaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMembers::route('/'),
            'create' => Pages\CreateMember::route('/novo'),
            'edit' => Pages\EditMember::route('/{record}'),
        ];
    }
}
