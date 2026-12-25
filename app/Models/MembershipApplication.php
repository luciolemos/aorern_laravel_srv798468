<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\ApplicationStatus;
use App\Enums\MemberCategory;
use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\UppercasesNames;
use App\Support\Cpf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Pedido de filiação feito pelo site. Não cria conta: a conta (com a senha escolhida
 * aqui) e o cadastro de associado só nascem na aprovação (MembershipWorkflow).
 */
class MembershipApplication extends Model
{
    use DeletesReplacedUploads, UppercasesNames, RecordsActivity;

    /** @var list<string> */
    protected array $uppercaseColumns = ['name', 'mother_name', 'father_name', 'war_name'];

    protected $guarded = ['id'];

    protected $hidden = ['password'];

    /** @var list<string> a foto fica com o associado depois da aprovação; veja deleting() */
    protected array $uploadColumns = [];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'documents' => 'array',
            'annual_fee_acknowledged_at' => 'datetime',
            'status' => ApplicationStatus::class,
            'category' => MemberCategory::class,
            'terms_accepted_at' => 'datetime',
            'npor_declared_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'complemented_at' => 'datetime',
            'notified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Pedido apagado (ex.: a pedido do titular, LGPD): some com os documentos e,
        // se não virou associado, com a foto.
        static::deleted(function (self $application) {
            foreach ($application->documents ?? [] as $path) {
                Storage::disk('private')->delete($path);
            }

            if ($application->member_id === null && filled($application->photo) && str_starts_with($application->photo, 'uploads/')) {
                Storage::disk('site')->delete($application->photo);
            }
        });
    }

    protected function cpf(): Attribute
    {
        return Attribute::set(fn (?string $value) => Cpf::digits($value));
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', ApplicationStatus::open());
    }

    /**
     * Foto para exibir: a enviada no pedido; se o arquivo não existe mais (ex.: apagado ao trocar
     * a foto do associado antes desta correção), a foto atual do associado.
     */
    public function displayPhoto(): ?string
    {
        if (filled($this->photo) && Storage::disk('site')->exists($this->photo)) {
            return $this->photo;
        }

        return $this->member?->photo ?: $this->photo;
    }

    public function photoUrl(): ?string
    {
        $photo = $this->displayPhoto();

        return filled($photo) ? Storage::disk('site')->url($photo) : null;
    }

    /** Histórico: aprovar, recusar e pedir complemento têm nome próprio. */
    protected function activityAction(string $event, array $changes): string
    {
        if ($event === 'updated' && isset($changes['status'])) {
            return match ($this->status) {
                \App\Enums\ApplicationStatus::Aprovada => 'membership_application.approved',
                \App\Enums\ApplicationStatus::Rejeitada => 'membership_application.rejected',
                \App\Enums\ApplicationStatus::Complementacao => 'membership_application.complement_requested',
                default => 'membership_application.updated',
            };
        }

        return 'membership_application.'.$event;
    }

    /** Rótulo do arquivo enviado, pelo começo do nome que o site grava (ver MembershipController). */
    public static function documentKind(string $path): string
    {
        return match (true) {
            str_starts_with(basename($path), 'comprovante-npor-') => 'Comprovante do NPOR',
            str_starts_with(basename($path), 'identidade-') => 'Identidade',
            default => 'Documento',
        };
    }
}
