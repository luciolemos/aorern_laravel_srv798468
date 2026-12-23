<?php

namespace App\Console\Commands;

use App\Enums\FeePaymentStatus;
use App\Enums\MemberStatus;
use App\Mail\AnnualFeeReminder;
use App\Models\Member;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Lembrete por e-mail da anuidade obrigatória a vencer: um aviso a 30 dias e outro a 7 dias do vencimento
 * (31/03, ou o prazo de 30 dias de quem entrou depois). Roda todo dia pelo agendador (routes/console.php);
 * cada aviso sai uma vez por associado e ano (tabela annual_fee_reminders). Não avisa quem já pagou nem
 * quem já enviou o comprovante.
 */
class SendAnnualFeeReminders extends Command
{
    protected $signature = 'anuidade:lembretes {--simular : Só lista quem receberia, sem enviar}';

    protected $description = 'Envia o lembrete por e-mail da anuidade a vencer (30 e 7 dias antes)';

    /** Etapas: nome => maior número de dias antes do vencimento (a menor etapa que couber vale). */
    private const STAGES = ['7d' => 7, '30d' => 30];

    public function handle(): int
    {
        $today = CarbonImmutable::today();
        $simulate = (bool) $this->option('simular');
        $sent = 0;

        $members = Member::query()->where('status', MemberStatus::Ativo)->with(['annualFeePayments', 'user'])->get();

        foreach ($members as $member) {
            $situation = $member->feeSituation($today);
            if (! $situation) {
                continue;
            }

            $pending = $member->annualFeePayments->where('status', FeePaymentStatus::Pendente)->pluck('year')->map(fn ($y) => (int) $y)->all();

            foreach ($situation->open as $year => $due) {
                $stage = $this->stage((int) $today->diffInDays($due, false));
                $email = $member->user?->email ?? $member->email;

                if ($stage === null || in_array($year, $pending, true) || blank($email) || $this->alreadySent($member, $year, $stage)) {
                    continue;
                }

                $this->line(($simulate ? '[simulação] ' : '')."{$member->registration} · anuidade {$year} · vence em {$due->format('d/m/Y')} · aviso {$stage}");

                if ($simulate) {
                    $sent++;

                    continue;
                }

                try {
                    Mail::to($email, $member->name)->send(new AnnualFeeReminder($member, $year, $due));
                    DB::table('annual_fee_reminders')->insert(['member_id' => $member->id, 'year' => $year, 'stage' => $stage, 'sent_at' => now()]);
                    $sent++;
                } catch (Throwable $e) {
                    Log::warning("Lembrete de anuidade {$year} para o associado #{$member->id} não enviado: {$e->getMessage()}");
                }
            }
        }

        $this->info(($simulate ? 'Receberiam' : 'Lembretes enviados').": {$sent}.");

        return self::SUCCESS;
    }

    /** Etapa do aviso pelos dias que faltam: 0 a 7 → "7d"; 8 a 30 → "30d"; fora disso, nenhum. */
    private function stage(int $daysLeft): ?string
    {
        if ($daysLeft < 0) {
            return null;
        }

        foreach (self::STAGES as $stage => $max) {
            if ($daysLeft <= $max) {
                return $stage;
            }
        }

        return null;
    }

    private function alreadySent(Member $member, int $year, string $stage): bool
    {
        // O de 7 dias também cobre o de 30: quem entra perto do vencimento recebe um aviso só.
        $stages = $stage === '30d' ? ['30d', '7d'] : ['7d'];

        return DB::table('annual_fee_reminders')->where('member_id', $member->id)->where('year', $year)->whereIn('stage', $stages)->exists();
    }
}
