<?php

namespace App\Providers;

use App\Filament\Support\BrandButtonComponent;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\SiteAssistant;
use BladeUI\Icons\Factory as IconFactory;
use Filament\Support\View\Components\ButtonComponent;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ButtonComponent::class, BrandButtonComponent::class);

        // Ícones das redes sociais (Font Awesome Free, CC BY 4.0): @svg('rede-instagram') etc.
        // Só os poucos que o site usa, copiados para resources/svg/redes.
        $this->callAfterResolving(IconFactory::class, fn (IconFactory $icons) => $icons->add('redes', [
            'path' => resource_path('svg/redes'),
            'prefix' => 'rede',
        ]));
    }

    public function boot(): void
    {
        // Atrás do proxy/HTTPS do servidor, os links gerados saem com https.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Password::defaults(fn () => Password::min(8)->letters()->numbers());

        // Último acesso e o anterior, exibidos no menu do usuário do painel.
        Event::listen(Login::class, function (Login $event) {
            if ($event->user instanceof User) {
                $event->user->recordLogin(request()->ip());
            }
        });

        // Histórico de atividades: entradas e saídas da equipe do painel e tentativas recusadas.
        $isStaff = fn ($user) => $user instanceof User && ($user->role?->canAccessPanel() ?? false);
        Event::listen(Login::class, function (Login $event) use ($isStaff) {
            if ($isStaff($event->user)) {
                AuditLog::record('login.success', user: $event->user);
            }
        });
        Event::listen(Logout::class, function (Logout $event) use ($isStaff) {
            if ($isStaff($event->user)) {
                AuditLog::record('logout', user: $event->user);
            }
        });
        Event::listen(Failed::class, function (Failed $event) {
            $email = (string) ($event->credentials['email'] ?? '');
            AuditLog::record('login.failed', details: array_filter(['email' => \Illuminate\Support\Str::limit($email, 120)]), user: $event->user instanceof User ? $event->user : null);
        });

        // Formulários públicos: contra robôs e abuso.
        RateLimiter::for('forms', fn (Request $request) => [
            Limit::perMinute(5)->by('min:'.$request->ip()),
            Limit::perDay(30)->by('day:'.$request->ip()),
        ]);

        // Guardião, o assistente virtual: limites por visitante e do site inteiro, contra abuso e gasto inesperado.
        RateLimiter::for('assistant', function (Request $request): array {
            $tooMany = fn (string $answer) => fn () => response()->json(['answer' => $answer], 429);
            $limits = config('assistant.limits');

            return [
                Limit::perMinute($limits['per_minute_per_visitor'])->by('assistant-min:'.$request->ip())
                    ->response($tooMany('Você enviou muitas perguntas seguidas. Aguarde um minuto e tente de novo.')),
                Limit::perDay($limits['per_day_per_visitor'])->by('assistant-day:'.$request->ip())
                    ->response($tooMany('Você chegou ao limite de perguntas de hoje. Para continuar, fale com a AORE/RN pelo formulário de contato ou pelo WhatsApp.')),
                Limit::perDay($limits['per_day_total'])->by('assistant-site')
                    ->response($tooMany(SiteAssistant::UNAVAILABLE_ANSWER)),
            ];
        });

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)->by(strtolower((string) $request->input('email')).'|'.$request->ip()));
    }
}
