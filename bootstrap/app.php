<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Atrás da CDN da Hostinger (hospedagem compartilhada), o IP do visitante e o HTTPS
        // chegam nos cabeçalhos X-Forwarded-*. TRUSTED_PROXIES diz em quem confiar: "*" na
        // Hostinger; vazio (padrão) onde o PHP recebe a conexão direto, como na VPS. Sem isso,
        // o histórico de atividades e o "acesso anterior" registrariam o IP da CDN.
        if ($proxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(at: $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
