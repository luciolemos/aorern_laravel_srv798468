<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\BoardTermStatus;
use App\Enums\UserRole;
use App\Models\Concerns\DeletesReplacedUploads;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SensitiveParameter;

/**
 * Conta de acesso. Associados (perfil "associado") usam a área do associado no site;
 * admin, gerente e operador entram também no painel (/painel), com 2FA obrigatório.
 */
#[Fillable(['name', 'email', 'password', 'role', 'is_active', 'avatar'])]
#[Hidden(['password', 'remember_token', 'app_authentication_secret', 'app_authentication_recovery_codes'])]
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery, HasAvatar
{
    use DeletesReplacedUploads, RecordsActivity;

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** @var list<string> */
    protected array $uploadColumns = ['avatar'];

    /** Iguais aos padrões da tabela, para valerem já no objeto recém-criado. */
    protected $attributes = [
        'role' => 'associado',
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'app_authentication_secret' => 'encrypted',
            'app_authentication_recovery_codes' => 'encrypted:array',
            'last_login_at' => 'datetime',
            'previous_login_at' => 'datetime',
        ];
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    /**
     * Função exibida no menu do usuário do painel: o(s) cargo(s) na diretoria em
     * exercício (ex.: "Presidente") ou, sem cargo, o perfil de acesso.
     */
    public function panelTitle(): string
    {
        $positions = $this->member
            ? BoardMembership::query()
                ->where('member_id', $this->member->id)
                ->whereHas('term', fn ($q) => $q->where('status', BoardTermStatus::Active))
                ->with('position')
                ->get()
                ->map(fn (BoardMembership $m) => $m->position?->name)
                ->filter()
                ->unique()
            : collect();

        return $positions->isNotEmpty()
            ? $positions->join(' · ')
            : ($this->role?->getLabel() ?? '');
    }

    /**
     * Perfil vindo da diretoria: o maior perfil (gerente > operador) entre os cargos do
     * associado em mandato em exercício; sem cargo, volta a "associado".
     * Administrador nunca é alterado por aqui.
     */
    public function syncBoardRole(): void
    {
        if ($this->role === UserRole::Admin || ! $this->member) {
            return;
        }

        $roles = BoardMembership::query()
            ->where('member_id', $this->member->id)
            ->whereNotNull('panel_role')
            ->whereHas('term', fn ($q) => $q->where('status', BoardTermStatus::Active))
            ->pluck('panel_role')
            ->map(fn ($r) => $r instanceof UserRole ? $r : UserRole::from($r));

        $role = $roles->contains(UserRole::Gerente) ? UserRole::Gerente
            : ($roles->contains(UserRole::Operador) ? UserRole::Operador : UserRole::Associado);

        if ($this->role !== $role) {
            $this->forceFill(['role' => $role])->save();
        }
    }

    public function hasRole(UserRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function managesMembers(): bool
    {
        return $this->role?->managesMembers() ?? false;
    }

    /** Iniciais do primeiro e do último nome, para o avatar. */
    public function initials(): string
    {
        $parts = Str::of((string) $this->name)->squish()->explode(' ')->filter()->values();

        if ($parts->isEmpty()) {
            return '?';
        }

        $first = mb_substr($parts->first(), 0, 1);
        $last = $parts->count() > 1 ? mb_substr($parts->last(), 0, 1) : '';

        return mb_strtoupper($first.$last);
    }

    /** Foto da conta, ou a do cadastro de associado, ou null (aí aparecem as iniciais). */
    public function avatarUrl(): ?string
    {
        $path = $this->avatar ?: $this->member?->photo;

        return filled($path) ? Storage::disk('site')->url($path) : null;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatarUrl();
    }

    public function hasTwoFactorEnabled(): bool
    {
        return filled($this->app_authentication_secret);
    }

    public function recordLogin(?string $ip): void
    {
        $this->forceFill([
            'previous_login_at' => $this->last_login_at,
            'previous_login_ip' => $this->last_login_ip,
            'last_login_at' => now(),
            'last_login_ip' => $ip,
        ])->saveQuietly();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->is_active && ($this->role?->canAccessPanel() ?? false);
    }

    public function getAppAuthenticationSecret(): ?string
    {
        return $this->app_authentication_secret;
    }

    public function saveAppAuthenticationSecret(#[SensitiveParameter] ?string $secret): void
    {
        $this->app_authentication_secret = $secret;
        $this->save();
    }

    public function getAppAuthenticationHolderName(): string
    {
        return $this->email;
    }

    /** @return ?array<string> */
    public function getAppAuthenticationRecoveryCodes(): ?array
    {
        return $this->app_authentication_recovery_codes;
    }

    /** @param  ?array<string>  $codes */
    public function saveAppAuthenticationRecoveryCodes(#[SensitiveParameter] ?array $codes): void
    {
        $this->app_authentication_recovery_codes = $codes;
        $this->save();
    }

    /** Histórico: troca de senha, 2FA zerado e mudança de perfil têm nome próprio. */
    protected function activityAction(string $event, array $changes): string
    {
        if ($event !== 'updated') {
            return 'user.'.$event;
        }

        return match (true) {
            array_key_exists('app_authentication_secret', $changes) && blank($this->app_authentication_secret) => 'user.two_factor_reset',
            isset($changes['role']) => 'user.role_changed',
            array_keys($changes) === ['password'] => 'user.password_changed',
            default => 'user.updated',
        };
    }
}
