<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Deploy na Hostinger: quando chega uma versão nova (arquivo REVISION), roda as migrações e
// refaz os caches. A Action já faz isso logo após o envio; o agendador é a reserva. Precisa do
// cron do servidor chamando "php artisan schedule:run" a cada minuto. Sem o arquivo REVISION
// (VPS de desenvolvimento), não faz nada.
Schedule::command('deploy:concluir')
    ->everyMinute()
    ->withoutOverlapping()
    ->when(fn (): bool => file_exists(base_path('REVISION')));

// Lembrete por e-mail da anuidade a vencer (30 e 7 dias antes; ver anuidade:lembretes). Só na produção
// (arquivo REVISION), às 9h de Fortaleza.
Schedule::command('anuidade:lembretes')
    ->dailyAt('09:00')
    ->withoutOverlapping()
    ->when(fn (): bool => file_exists(base_path('REVISION')));

// Apaga os registros vencidos: dias de acesso dos associados com mais de 12 meses (MemberVisit).
Schedule::command('model:prune', ['--model' => [\App\Models\MemberVisit::class]])
    ->dailyAt('03:30')
    ->withoutOverlapping()
    ->when(fn (): bool => file_exists(base_path('REVISION')));
