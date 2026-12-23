<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\DigitalCard;
use App\Models\Member;
use Faker\Factory;
use Faker\Generator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Troca os dados pessoais do banco por dados fictícios (LGPD), só no desenvolvimento.
 *
 * Associados, pedidos de filiação, carteirinhas, mensagens do site e contas de associados recebem
 * nomes, CPF, RG, nascimento, contato, endereço, filiação e número de aluno inventados; fotos e
 * documentos enviados são apagados (os pedidos ficam com o ícone da marca e um documento fictício). O ano, a turma, o posto, a arma,
 * a categoria e a situação continuam, para o site e o painel seguirem com a mesma cara.
 *
 * Não mexe nas contas da equipe do painel (para ela continuar entrando) nem no conteúdo do site.
 * As alterações vão direto ao banco: não geram histórico de atividades nem e-mails.
 *
 * Recusa-se a rodar na produção: APP_ENV=production, arquivo REVISION (só existe no pacote da
 * Hostinger), banco da conta da produção ou sem o Faker (a produção não instala pacotes de dev).
 */
class FakePersonalData extends Command
{
    protected $signature = 'dados:ficticios {--force : Não pede confirmação}';

    protected $description = 'Troca os dados pessoais do desenvolvimento por dados fictícios (nunca na produção)';

    private const CITIES = ['Natal', 'Parnamirim', 'Mossoró', 'Caicó', 'Currais Novos', 'São Gonçalo do Amarante', 'Macaíba', 'Ceará-Mirim', 'Açu', 'Pau dos Ferros'];

    private const DISTRICTS = ['Tirol', 'Petrópolis', 'Lagoa Nova', 'Capim Macio', 'Ponta Negra', 'Candelária', 'Alecrim', 'Cidade Alta', 'Nova Parnamirim', 'Neópolis'];

    private const PLACEHOLDER = 'filiacao/ficticio/documento-ficticio.pdf';

    /** O pedido de filiação exige foto: fica o ícone da marca, que é do projeto e nunca é apagado. */
    private const APPLICATION_PHOTO = 'images/brand/aorern-icone.svg';

    private Generator $faker;

    /** @var array<string, true> */
    private array $cpfs = [];

    public function handle(): int
    {
        if ($reason = $this->refusal()) {
            $this->error('Recusado: '.$reason.'. Este comando só roda no desenvolvimento.');

            return self::FAILURE;
        }

        $this->warn('Isto troca, sem volta, os dados pessoais do banco "'.DB::connection()->getDatabaseName().'" por dados fictícios e apaga fotos e documentos enviados.');
        if (! $this->option('force') && ! $this->confirm('Continuar?')) {
            return self::FAILURE;
        }

        $this->faker = Factory::create('pt_BR');

        $counts = DB::transaction(fn () => [
            'associados' => $this->members(),
            'pedidos de filiação' => $this->applications(),
            'carteirinhas' => $this->cards(),
            'comprovantes de anuidade' => $this->feeReceipts(),
            'contas de associados' => $this->associateUsers(),
            'mensagens do site' => $this->contactMessages(),
            'linhas do histórico' => $this->auditLogs(),
        ]);

        $this->table(['Registro', 'Trocados'], collect($counts)->map(fn ($n, $k) => [$k, $n])->values()->all());
        $this->info('Pronto. As contas da equipe do painel não foram alteradas.');

        return self::SUCCESS;
    }

    private function refusal(): ?string
    {
        return match (true) {
            app()->isProduction() => 'APP_ENV é production',
            file_exists(base_path('REVISION')) => 'há um arquivo REVISION (pacote da produção)',
            str_starts_with((string) DB::connection()->getDatabaseName(), 'u586998430') => 'o banco é o da produção',
            ! class_exists(Factory::class) => 'o Faker não está instalado',
            default => null,
        };
    }

    /** @var array<int, array<string, mixed>> identidade nova de cada associado, por id */
    private array $identities = [];

    private function members(): int
    {
        $taken = [];

        foreach (DB::table('members')->orderBy('id')->get() as $member) {
            $identity = $this->identity();

            // Número de aluno novo, sem repetir na turma; a matrícula acompanha (AAAA-NN).
            do {
                $number = (string) $this->faker->numberBetween(1, 180);
            } while (isset($taken[$member->npor_year.'-'.$number]));
            $taken[$member->npor_year.'-'.$number] = true;

            $base = filled($member->military_number) ? Member::registrationBase($member->npor_year, $number) : null;
            $registration = $base ?? $member->registration;
            for ($seq = 2; DB::table('members')->where('registration', $registration)->where('id', '!=', $member->id)->exists(); $seq++) {
                $registration = $base.'/'.$seq;
            }

            $this->deletePublicUpload($member->photo);
            DB::table('members')->where('id', $member->id)->update([
                ...$identity,
                'photo' => null,
                'notes' => null,
                'military_number' => filled($member->military_number) ? $number : null,
                'registration' => $registration,
            ]);
            $this->identities[$member->id] = $identity + ['registration' => $registration];
        }

        return count($this->identities);
    }

    /** Comprovantes de anuidade são documentos bancários: troca cada um pelo PDF de exemplo, e as observações somem. */
    private function feeReceipts(): int
    {
        $count = 0;

        foreach (DB::table('annual_fee_payments')->get() as $payment) {
            if (is_string($payment->receipt) && str_starts_with($payment->receipt, 'anuidades/') && ! str_contains($payment->receipt, '..')) {
                Storage::disk('private')->delete($payment->receipt);
            }
            Storage::disk('private')->put(self::PLACEHOLDER, $this->placeholderPdf());

            DB::table('annual_fee_payments')->where('id', $payment->id)->update([
                'receipt' => $payment->receipt ? self::PLACEHOLDER : null,
                'notes' => null,
                'review_note' => $payment->review_note ? 'Motivo de exemplo.' : null,
            ]);
            $count++;
        }

        return $count;
    }

    private function applications(): int
    {
        $count = 0;

        foreach (DB::table('membership_applications')->get() as $application) {
            $identity = $this->identities[$application->member_id] ?? $this->identity();
            unset($identity['registration']);

            $this->deletePublicUpload($application->photo);
            foreach (json_decode((string) $application->documents, true) ?: [] as $path) {
                if (is_string($path) && str_starts_with($path, 'filiacao/') && ! str_contains($path, '..') && $path !== self::PLACEHOLDER) {
                    Storage::disk('private')->delete($path);
                }
            }
            Storage::disk('private')->put(self::PLACEHOLDER, $this->placeholderPdf());

            DB::table('membership_applications')->where('id', $application->id)->update([
                ...$identity,
                'password' => Hash::make(Str::random(40)),
                'photo' => self::APPLICATION_PHOTO,
                'military_number' => DB::table('members')->where('id', $application->member_id)->value('military_number')
                    ?? (string) $this->faker->numberBetween(1, 180),
                'documents' => json_encode([self::PLACEHOLDER]),
                'applicant_notes' => null,
                'admin_notes' => null,
                'notification_error' => null,
            ]);
            $count++;
        }

        return $count;
    }

    private function cards(): int
    {
        $count = 0;

        foreach (DB::table('digital_cards')->get() as $card) {
            $member = Member::find($card->member_id);
            $snapshot = json_decode((string) $card->snapshot, true) ?: [];
            if ($member === null || $snapshot === []) {
                continue;
            }

            DigitalCard::deletePhotoCopy($snapshot['photo'] ?? null);
            DB::table('digital_cards')->where('id', $card->id)->update(['snapshot' => json_encode([
                ...$snapshot,
                'name' => $member->name,
                'display_name' => $member->displayName(),
                'registration' => $member->registration,
                'photo' => null,
                'photo_source' => null,
            ])]);
            $count++;
        }

        return $count;
    }

    private function associateUsers(): int
    {
        $count = 0;
        $members = DB::table('members')->whereNotNull('user_id')->pluck('id', 'user_id');

        foreach (DB::table('users')->where('role', UserRole::Associado->value)->get() as $user) {
            $identity = $this->identities[$members[$user->id] ?? 0] ?? $this->identity();
            DB::table('users')->where('id', $user->id)->update([
                'name' => Str::title(Str::lower($identity['name'])),
                'email' => 'conta.'.$user->id.'.'.$identity['email'],
                'avatar' => null,
                'last_login_ip' => null,
                'previous_login_ip' => null,
            ]);
            $count++;
        }

        return $count;
    }

    private function contactMessages(): int
    {
        $count = 0;

        foreach (DB::table('contact_messages')->get() as $message) {
            $identity = $this->identity();
            DB::table('contact_messages')->where('id', $message->id)->update([
                'name' => Str::title(Str::lower($identity['name'])),
                'email' => $identity['email'],
                'phone' => $message->phone ? $identity['phone'] : null,
                'message' => 'Mensagem fictícia de teste. '.$this->faker->sentence(12),
                'reply_body' => $message->reply_body ? 'Resposta fictícia de teste.' : null,
                'ip' => null,
            ]);
            $count++;
        }

        return $count;
    }

    /** Nome do associado/pedido no histórico passa a ser o fictício; e-mail digitado em entrada recusada some. */
    private function auditLogs(): int
    {
        $count = 0;
        $names = DB::table('members')->pluck('name', 'id');
        $applications = DB::table('membership_applications')->pluck('name', 'id');

        foreach (DB::table('audit_logs')->get() as $log) {
            $label = match ($log->subject_type) {
                Member::class => $names[$log->subject_id] ?? null,
                \App\Models\MembershipApplication::class => $applications[$log->subject_id] ?? null,
                default => null,
            };
            $details = json_decode((string) $log->details, true);
            $hasEmail = is_array($details) && isset($details['email']);

            if ($label === null && ! $hasEmail) {
                continue;
            }

            DB::table('audit_logs')->where('id', $log->id)->update([
                'subject_label' => $label ?? $log->subject_label,
                'details' => $hasEmail ? json_encode([...$details, 'email' => 'ocultado@example.com']) : $log->details,
            ]);
            $count++;
        }

        return $count;
    }

    /** Pessoa inventada, com os campos comuns a associado e pedido de filiação. */
    private function identity(): array
    {
        $first = $this->faker->firstNameMale();
        $last = $this->faker->lastName();
        $name = Str::upper($first.' '.$this->faker->lastName().' '.$last);

        do {
            $cpf = $this->faker->cpf(false);
        } while (isset($this->cpfs[$cpf]) || DB::table('members')->where('cpf', $cpf)->exists());
        $this->cpfs[$cpf] = true;

        return [
            'name' => $name,
            'war_name' => Str::upper($last),
            'cpf' => $cpf,
            'rg' => $this->faker->numerify('#######'),
            'birth_date' => $this->faker->dateTimeBetween('-75 years', '-22 years')->format('Y-m-d'),
            'birth_state' => 'RN',
            'birth_city' => $this->faker->randomElement(self::CITIES),
            'email' => Str::slug($first.'.'.$last, '.').'.'.$this->faker->numerify('###').'@example.com',
            'phone' => '84900'.$this->faker->numerify('######'),
            'postal_code' => '590'.$this->faker->numerify('#####'),
            'street' => 'Rua '.$this->faker->lastName().' '.$this->faker->lastName(),
            'address_number' => (string) $this->faker->numberBetween(10, 2500),
            'address_complement' => null,
            'district' => $this->faker->randomElement(self::DISTRICTS),
            'city' => 'Natal',
            'state' => 'RN',
            'mother_name' => Str::upper($this->faker->firstNameFemale().' '.$this->faker->lastName().' '.$last),
            'father_name' => Str::upper($this->faker->firstNameMale().' '.$last),
        ];
    }

    /** Só apaga fotos enviadas pelo painel ou pelo site (public/uploads/...). */
    private function deletePublicUpload(?string $path): void
    {
        if (filled($path) && str_starts_with($path, 'uploads/') && ! str_contains($path, '..')) {
            Storage::disk('site')->delete($path);
        }
    }

    /** PDF mínimo de uma página com o texto "Documento fictício". */
    private function placeholderPdf(): string
    {
        $stream = "BT /F1 24 Tf 72 720 Td (Documento ficticio - desenvolvimento) Tj ET";
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($stream)." >>\nstream\n".$stream."\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $i => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n".$object."\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= str_pad((string) $offset, 10, '0', STR_PAD_LEFT)." 00000 n \n";
        }

        return $pdf.'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF\n";
    }
}
