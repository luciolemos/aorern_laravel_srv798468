<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\AnnualFee;
use App\Enums\DigitalCardStatus;
use App\Enums\MemberCategory;
use App\Enums\MemberStatus;
use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\UppercasesNames;
use App\Models\Concerns\OptimizesUploads;
use App\Support\Cpf;
use App\Support\FeeSituation;
use Carbon\CarbonInterface;
use App\Support\Phone;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/** Associado da AORE/RN (quadro social). */
class Member extends Model
{
    use DeletesReplacedUploads, OptimizesUploads, UppercasesNames, RecordsActivity;

    /** @var list<string> */
    protected array $uppercaseColumns = ['name', 'mother_name', 'father_name', 'war_name'];

    protected $guarded = ['id'];

    /** @var list<string> */
    protected array $uploadColumns = ['photo'];

    /** @var array<string, array{0:int,1:?int,2:bool}> */
    protected array $uploadSizes = ['photo' => [480, 480, true]];

    protected static function booted(): void
    {
        // Data em que a secretaria registrou o consentimento da família para o carômetro in memoriam.
        static::saving(function (Member $member): void {
            if ($member->isDirty('memorial_consent')) {
                $member->memorial_consent_at = $member->memorial_consent ? now() : null;
            }

            // Desde quando está na situação atual: o financeiro usa para saber quando a anuidade começa ou para.
            // Preenchida com hoje (ou a data de filiação, no cadastro) quando a situação muda, salvo outra data informada.
            if ($member->isDirty('status') && ! $member->isDirty('status_since')) {
                $member->status_since = $member->exists ? today() : ($member->joined_on ?? today());
            }
        });

        // As carteirinhas saem junto pelo banco (cascade), sem eventos: as cópias das fotos são apagadas aqui.
        static::deleting(function (Member $member): void {
            $photos = $member->digitalCards()->pluck('snapshot')
                ->map(fn ($snapshot) => (is_array($snapshot) ? $snapshot : json_decode((string) $snapshot, true))['photo'] ?? null)
                ->filter()->all();
            DB::afterCommit(fn () => array_map(DigitalCard::deletePhotoCopy(...), $photos));
        });
    }

    /**
     * Na aprovação, o associado passa a usar o mesmo arquivo da foto enviada na filiação.
     * Trocar ou apagar a foto do associado não apaga esse arquivo: ele é o registro do pedido.
     */
    protected static function keepsUpload(string $path): bool
    {
        return MembershipApplication::where('photo', $path)->exists();
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'joined_on' => 'date',
            'share_with_members' => 'boolean',
            'share_with_members_at' => 'datetime',
            'share_phone_with_members' => 'boolean',
            'share_phone_with_members_at' => 'datetime',
            'memorial_consent' => 'boolean',
            'memorial_consent_at' => 'datetime',
            'category' => MemberCategory::class,
            'status' => MemberStatus::class,
            'status_since' => 'date',
        ];
    }

    protected function cpf(): Attribute
    {
        return Attribute::set(fn (?string $value) => Cpf::digits($value));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function application(): HasOne
    {
        return $this->hasOne(MembershipApplication::class)->latestOfMany();
    }

    public function boardMemberships(): HasMany
    {
        return $this->hasMany(BoardMembership::class);
    }

    /** Dias em que usou a área do associado (relatório "Acessos dos associados"). */
    public function visits(): HasMany
    {
        return $this->hasMany(MemberVisit::class);
    }

    public function digitalCards(): HasMany
    {
        return $this->hasMany(DigitalCard::class);
    }

    public function activeCard(): HasOne
    {
        return $this->hasOne(DigitalCard::class)
            ->ofMany(['issued_at' => 'max'], fn ($q) => $q->where('status', DigitalCardStatus::Ativa));
    }

    /** Última carteirinha emitida, em qualquer situação (para mostrar também a revogada). */
    public function latestCard(): HasOne
    {
        return $this->hasOne(DigitalCard::class)->ofMany(['issued_at' => 'max', 'id' => 'max']);
    }

    public function photoUrl(): ?string
    {
        return filled($this->photo) ? Storage::disk('site')->url($this->photo) : null;
    }

    public function displayName(): string
    {
        return filled($this->war_name) && filled($this->rank)
            ? "{$this->rank} {$this->war_name}"
            : $this->name;
    }

    /** Associados ativos que aceitaram aparecer aos outros associados (aniversariantes, Minha turma). */
    public function scopeSharedWithMembers(Builder $query): void
    {
        $query->where('status', MemberStatus::Ativo)->where('share_with_members', true);
    }

    /**
     * Carômetro: os ativos que aceitaram aparecer e, in memoriam, os falecidos que aceitaram em vida
     * ou cuja família autorizou (memorial_consent, marcado pela secretaria).
     */
    public function scopeOnRoster(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q
            ->where(fn (Builder $q) => $q->where('status', MemberStatus::Ativo)->where('share_with_members', true))
            ->orWhere(fn (Builder $q) => $q->where('status', MemberStatus::Falecido)
                ->where(fn (Builder $q) => $q->where('share_with_members', true)->orWhere('memorial_consent', true))));
    }

    /** Anuidade pela categoria (Estatuto, Art. 9 a 11): obrigatória, facultativa ou isento. */
    public function annualFee(): AnnualFee
    {
        return ($this->category ?? MemberCategory::Efetivo)->annualFee();
    }

    public function annualFeePayments(): HasMany
    {
        return $this->hasMany(AnnualFeePayment::class)->orderByDesc('year')->orderByDesc('id');
    }

    /** Situação da anuidade obrigatória (em dia, a vencer, suspenso, afastado); null se não se aplica. */
    public function feeSituation(?CarbonInterface $on = null): ?FeeSituation
    {
        return FeeSituation::for($this, $on);
    }

    /**
     * Em dia com o estatuto (Art. 11 e 96): quem não tem anuidade obrigatória está sempre em dia; os demais,
     * enquanto não houver anuidade vencida sem pagamento.
     */
    public function isInGoodStanding(?CarbonInterface $on = null): bool
    {
        return $this->feeSituation($on)?->standing->inGoodStanding() ?? true;
    }

    /** Pode votar e ser votado agora: ativo, categoria com voto (Art. 23, § 2º) e em dia (Art. 11 e 55, § 3º). */
    public function canVote(?CarbonInterface $on = null): bool
    {
        return $this->status === MemberStatus::Ativo && ($this->category?->canVote() ?? false) && $this->isInGoodStanding($on);
    }

    /**
     * Anos que o associado pode pagar pela área dele: os em aberto (obrigatória) ou o ano corrente (facultativa),
     * sem os que já têm comprovante aguardando conferência.
     *
     * @return list<int>
     */
    public function payableYears(?CarbonInterface $on = null): array
    {
        $on ??= now();
        $pending = $this->annualFeePayments->where('status', \App\Enums\FeePaymentStatus::Pendente)->pluck('year')->map(fn ($y) => (int) $y)->all();

        $years = match (true) {
            $this->status !== MemberStatus::Ativo => [],
            $this->annualFee() === AnnualFee::Obrigatoria => $this->feeSituation($on)?->unpaidYears() ?? [],
            $this->annualFee() === AnnualFee::Facultativa && $on->year >= FeeSituation::startYear()
                && ! in_array($on->year, FeeSituation::paidYears($this), true) => [$on->year],
            default => [],
        };

        return array_values(array_diff($years, $pending));
    }

    public function isDeceased(): bool
    {
        return $this->status === MemberStatus::Falecido;
    }

    /**
     * WhatsApp para os outros associados, com a mensagem já escrita; null se ele não autorizou
     * (aparecer nas listas e mostrar o WhatsApp são autorizações separadas) ou não tem celular.
     */
    public function whatsappForMembers(string $message): ?string
    {
        if (! $this->share_with_members || ! $this->share_phone_with_members || $this->isDeceased()) {
            return null;
        }

        $url = Phone::whatsappUrl($this->phone);

        return $url ? $url.'?text='.rawurlencode($message) : null;
    }

    public function isBirthday(?CarbonInterface $today = null): bool
    {
        $today ??= now();

        return $this->birth_date !== null
            && $this->birth_date->month === $today->month
            && $this->birth_date->day === $today->day;
    }

    public function location(): ?string
    {
        return collect([$this->city, $this->state])->filter()->implode('/') ?: null;
    }

    /** Base da matrícula (AAAA-NN) ou null se faltar o ano (4 dígitos) ou o número (até 3 dígitos). */
    public static function registrationBase(?string $nporYear, ?string $militaryNumber): ?string
    {
        $year = preg_replace('/\D/', '', (string) $nporYear);
        $number = preg_replace('/\D/', '', (string) $militaryNumber);

        return strlen($year) === 4 && $number !== '' && strlen($number) <= 3
            ? $year.'-'.str_pad($number, 2, '0', STR_PAD_LEFT)
            : null;
    }

    /** A matrícula não bate com o ano e o número atuais (ex.: dados corrigidos depois do cadastro). */
    public function registrationIsOutdated(): bool
    {
        $base = static::registrationBase($this->npor_year, $this->military_number);

        return $base !== null && $this->registration !== $base && ! str_starts_with((string) $this->registration, $base.'/');
    }

    /**
     * Matrícula: <ano NPOR>-<nº com 2 dígitos>, ex.: 2010-10 (com sufixo /2, /3... se repetir).
     * Não leva a categoria: ela muda com o tempo e a matrícula é permanente.
     * Sem esses dados, ASSOC-<ano corrente>-<sequência>.
     */
    public static function nextRegistration(?string $nporYear, ?string $militaryNumber): string
    {
        if ($base = static::registrationBase($nporYear, $militaryNumber)) {
            $candidate = $base;

            for ($seq = 2; static::where('registration', $candidate)->exists(); $seq++) {
                $candidate = $base.'/'.$seq;
            }

            return $candidate;
        }

        $prefix = 'ASSOC-'.now()->format('Y').'-';
        $last = static::where('registration', 'like', $prefix.'%')->orderByDesc('registration')->value('registration');
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
