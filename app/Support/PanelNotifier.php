<?php

namespace App\Support;

use App\Enums\PostStatus;
use App\Enums\UserRole;
use App\Filament\Resources\AnnualFeePayments\AnnualFeePaymentResource;
use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\MembershipApplications\MembershipApplicationResource;
use App\Filament\Resources\Posts\PostResource;
use App\Models\AnnualFeePayment;
use App\Models\ContactMessage;
use App\Models\MembershipApplication;
use App\Models\Post;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Avisos do sininho do painel (notificações no banco). Uma falha aqui nunca
 * interrompe a ação principal (filiação, contato, notícia): só vai para o log.
 */
class PanelNotifier
{
    public static function newApplication(MembershipApplication $application): void
    {
        static::send(
            static::managers(),
            'Nova solicitação de filiação',
            trim("{$application->name} · {$application->rank} {$application->war_name} · NPOR {$application->npor_year}"),
            'heroicon-o-identification',
            'warning',
            fn () => MembershipApplicationResource::getUrl('view', ['record' => $application], panel: 'admin'),
            'Analisar',
        );
    }

    public static function applicationComplemented(MembershipApplication $application): void
    {
        static::send(
            static::managers(),
            'Filiação complementada',
            "{$application->name} enviou o que faltava. O pedido voltou para análise.",
            'heroicon-o-arrow-path',
            'info',
            fn () => MembershipApplicationResource::getUrl('view', ['record' => $application], panel: 'admin'),
            'Analisar',
        );
    }

    public static function feePaymentSent(AnnualFeePayment $payment): void
    {
        static::send(
            static::managers(),
            'Comprovante de anuidade',
            "{$payment->member?->name} · anuidade {$payment->year} · {$payment->amountText()}",
            'heroicon-o-banknotes',
            'warning',
            fn () => AnnualFeePaymentResource::getUrl(panel: 'admin'),
            'Conferir',
        );
    }

    public static function newContactMessage(ContactMessage $message): void
    {
        static::send(
            static::staff(),
            'Nova mensagem pelo site',
            "{$message->name}: ".Str::limit($message->subject, 80),
            'heroicon-o-envelope',
            'info',
            fn () => ContactMessageResource::getUrl(panel: 'admin'),
            'Abrir mensagens',
        );
    }

    /** Chamado quando a situação de uma notícia muda (ver Post::booted). */
    public static function postStatusChanged(Post $post): void
    {
        $url = fn () => PostResource::getUrl('edit', ['record' => $post], panel: 'admin');
        $author = $post->author;

        match ($post->status) {
            PostStatus::InReview => static::send(
                static::managers(),
                'Notícia para revisão',
                Str::limit($post->title, 90).($author ? " · por {$author->name}" : ''),
                'heroicon-o-document-magnifying-glass',
                'warning',
                $url,
                'Revisar',
            ),
            PostStatus::Published => $author ? static::send(
                collect([$author]),
                'Sua notícia foi publicada',
                Str::limit($post->title, 90),
                'heroicon-o-check-circle',
                'success',
                fn () => route('news.show', $post->slug),
                'Ver no site',
            ) : null,
            PostStatus::Rejected => $author ? static::send(
                collect([$author]),
                'Sua notícia foi devolvida',
                Str::limit($post->title, 60).(filled($post->review_note) ? ' — '.Str::limit($post->review_note, 140) : ''),
                'heroicon-o-arrow-uturn-left',
                'danger',
                $url,
                'Ajustar',
            ) : null,
            default => null,
        };
    }

    /** Toda a equipe com acesso ao painel. */
    public static function staff(): Collection
    {
        return User::query()->where('is_active', true)
            ->whereIn('role', [UserRole::Admin, UserRole::Gerente, UserRole::Operador])->get();
    }

    /** Quem decide filiações e publica notícias. */
    public static function managers(): Collection
    {
        return User::query()->where('is_active', true)
            ->whereIn('role', [UserRole::Admin, UserRole::Gerente])->get();
    }

    private static function send(Collection $users, string $title, string $body, string $icon, string $color, \Closure $url, string $label): void
    {
        try {
            // Quem fez a ação não precisa ser avisado dela.
            $users = $users->reject(fn (User $user) => $user->is(auth()->user()))
                ->filter(fn (User $user) => $user->role?->canAccessPanel());

            if ($users->isEmpty()) {
                return;
            }

            Notification::make()
                ->title($title)
                ->body($body)
                ->icon($icon)
                ->iconColor($color)
                ->actions([
                    Action::make('open')->label($label)->button()->url($url())->markAsRead(),
                    Action::make('read')->label('Marcar como lida')->link()->color('gray')->markAsRead(),
                ])
                ->sendToDatabase($users);
        } catch (Throwable $e) {
            Log::warning("Aviso do painel \"{$title}\" não registrado: {$e->getMessage()}");
        }
    }
}
