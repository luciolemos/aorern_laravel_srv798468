<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use App\Models\User;
use BackedEnum;
use DateTimeInterface;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Grava no histórico de atividades o que a equipe do painel cria, altera e exclui.
 * Ações do público (filiação pelo site, mensagens) e do próprio associado não entram.
 *
 * Dados pessoais (CPF, telefone, textos...) entram só como "campo alterado", sem valor;
 * os campos de VALUE_FIELDS entram com o antes e o depois.
 */
trait RecordsActivity
{
    /** Campos que não contam como alteração (técnicos ou de ordem). */
    private static array $activityIgnored = [
        'created_at', 'updated_at', 'remember_token', 'sort', 'slug', 'file_size', 'email_verified_at',
        'last_login_at', 'last_login_ip', 'previous_login_at', 'previous_login_ip',
        'app_authentication_recovery_codes', 'share_with_members_at', 'notified_at', 'notification_error',
        'reviewed_by', 'reviewed_at', 'complemented_at', 'snapshot', 'token', 'code',
    ];

    /** Campos registrados com antes → depois (o resto só pelo nome). */
    private static array $activityValueFields = [
        'status', 'is_published', 'is_active', 'is_featured', 'role', 'category', 'registration', 'panel_role',
        'seats', 'type', 'group', 'valid_until', 'starts_on', 'ends_on', 'published_on', 'event_date', 'year',
        'npor_year', 'military_situation', 'rank', 'share_with_members', 'status_since', 'amount', 'paid_on', 'method',
    ];

    public static function bootRecordsActivity(): void
    {
        static::created(fn ($model) => $model->recordActivity('created'));
        static::updated(fn ($model) => $model->recordActivity('updated'));
        static::deleted(fn ($model) => $model->recordActivity('deleted'));
    }

    /** Chave do tipo no histórico: Member → "member", BoardMembership → "board_membership". */
    public function activityKey(): string
    {
        return Str::snake(class_basename($this));
    }

    /** Nome legível do registro, guardado junto (continua legível se ele for excluído). */
    public function activitySubjectLabel(): ?string
    {
        // Lido direto dos atributos: alguns modelos têm métodos "name"/"title" que não são colunas.
        $attributes = $this->getAttributes();
        $label = $attributes['name'] ?? $attributes['title'] ?? null;

        return filled($label) ? (string) $label : '#'.$this->getKey();
    }

    /**
     * Ação mais específica que "updated", quando a mudança diz algo (ex.: filiação aprovada).
     *
     * @param  array<string, mixed>  $changes
     */
    protected function activityAction(string $event, array $changes): string
    {
        return $this->activityKey().'.'.$event;
    }

    protected function recordActivity(string $event): void
    {
        $user = Auth::user();

        // Só a equipe do painel: o público e o associado na área dele não entram.
        if (! $user instanceof User || ! ($user->role?->canAccessPanel() ?? false)) {
            return;
        }

        $changes = [];

        if ($event === 'updated') {
            foreach (array_keys($this->getChanges()) as $field) {
                if (in_array($field, self::$activityIgnored, true)) {
                    continue;
                }

                $changes[$field] = in_array($field, self::$activityValueFields, true)
                    ? ['from' => $this->activityValue($this->getOriginal($field)), 'to' => $this->activityValue($this->getAttribute($field))]
                    : null;
            }

            if ($changes === []) {
                return;
            }
        }

        AuditLog::record($this->activityAction($event, $changes), $this, $changes ? ['changes' => $changes] : []);
    }

    private function activityValue(mixed $value): ?string
    {
        return match (true) {
            $value === null => null,
            $value instanceof HasLabel => (string) $value->getLabel(),
            $value instanceof BackedEnum => (string) $value->value,
            $value instanceof DateTimeInterface => $value->format($value->format('H:i:s') === '00:00:00' ? 'd/m/Y' : 'd/m/Y H:i'),
            is_bool($value) => $value ? 'sim' : 'não',
            default => Str::limit((string) $value, 80),
        };
    }
}
