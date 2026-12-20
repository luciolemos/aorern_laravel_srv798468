<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Enums\MemberCategory;
use App\Enums\MemberStatus;
use App\Enums\UserRole;
use App\Mail\MembershipUpdate;
use App\Models\Member;
use App\Models\MembershipApplication;
use App\Models\User;
use App\Support\PanelNotifier;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Fluxo da filiação: pendente → (complementação ↔ pendente) → aprovada | rejeitada.
 *
 * Na aprovação, numa transação: cria (ou reaproveita, pelo CPF) o associado, cria a conta
 * de acesso com a senha escolhida no pedido (perfil "associado", sem painel) e liga tudo.
 * Cada decisão manda um e-mail ao solicitante; falha no envio não desfaz a decisão,
 * fica registrada em notification_error.
 */
class MembershipWorkflow
{
    public function approve(MembershipApplication $application, MemberCategory $category, ?string $note, ?User $reviewer): Member
    {
        $this->assertTransition($application, ApplicationStatus::Aprovada);

        $member = DB::transaction(function () use ($application, $category, $note, $reviewer) {
            $member = Member::where('cpf', $application->cpf)->first();

            if ($member && ! $member->category->canBecome($category)) {
                throw new DomainException("O associado já é {$member->category->getLabel()} e não pode passar a {$category->getLabel()}.");
            }

            $member ??= new Member([
                'registration' => Member::nextRegistration($application->npor_year, $application->military_number),
                'joined_on' => today(),
                'status' => MemberStatus::Ativo,
            ]);

            $member->fill([
                'name' => $application->name,
                'war_name' => $application->war_name,
                'cpf' => $application->cpf,
                'rg' => $application->rg,
                'cam' => $application->cam,
                'birth_date' => $application->birth_date,
                'birth_state' => $application->birth_state,
                'birth_city' => $application->birth_city,
                'email' => $application->email,
                'phone' => $application->phone,
                'postal_code' => $application->postal_code,
                'street' => $application->street,
                'address_number' => $application->address_number,
                'address_complement' => $application->address_complement,
                'district' => $application->district,
                'city' => $application->city,
                'state' => $application->state,
                'mother_name' => $application->mother_name,
                'father_name' => $application->father_name,
                'npor_year' => $application->npor_year,
                'npor_class' => $application->npor_class,
                'military_number' => $application->military_number,
                'rank' => $application->rank,
                'branch' => $application->branch,
                'military_situation' => $application->military_situation,
                'category' => $category,
            ]);

            if (blank($member->photo)) {
                $member->photo = $application->photo;
            }

            $member->user_id ??= $this->accountFor($application)->id;
            $member->save();

            $application->update([
                'status' => ApplicationStatus::Aprovada,
                'category' => $category,
                'admin_notes' => filled($note) ? trim($note) : null,
                'member_id' => $member->id,
                'user_id' => $member->user_id,
                'reviewed_by' => $reviewer?->id,
                'reviewed_at' => now(),
            ]);

            return $member;
        });

        $this->notify($application, 'approved');

        return $member;
    }

    public function reject(MembershipApplication $application, ?string $note, ?User $reviewer): void
    {
        $this->assertTransition($application, ApplicationStatus::Rejeitada);

        $application->update([
            'status' => ApplicationStatus::Rejeitada,
            'admin_notes' => filled($note) ? trim($note) : null,
            'reviewed_by' => $reviewer?->id,
            'reviewed_at' => now(),
        ]);

        $this->notify($application, 'rejected');
    }

    public function requestComplement(MembershipApplication $application, string $note, ?User $reviewer): void
    {
        $this->assertTransition($application, ApplicationStatus::Complementacao);

        if (blank($note)) {
            throw new DomainException('Explique o que o solicitante precisa complementar.');
        }

        $application->update([
            'status' => ApplicationStatus::Complementacao,
            'admin_notes' => trim($note),
            'reviewed_by' => $reviewer?->id,
            'reviewed_at' => now(),
        ]);

        $this->notify($application, 'complement');
    }

    /**
     * O solicitante respondeu à complementação (página /filiacao/acompanhar): volta para a fila.
     *
     * @param  list<string>  $newDocuments
     */
    public function complement(MembershipApplication $application, ?string $applicantNote, array $newDocuments): void
    {
        if ($application->status !== ApplicationStatus::Complementacao) {
            throw new DomainException('Este pedido não está aguardando complementação.');
        }

        $application->update([
            'status' => ApplicationStatus::Pendente,
            'applicant_notes' => trim(collect([$application->applicant_notes, $applicantNote ? 'Complementação: '.$applicantNote : null])->filter()->implode("\n\n")) ?: null,
            'documents' => array_values(array_merge($application->documents ?? [], $newDocuments)),
            'complemented_at' => now(),
        ]);

        $this->notifySecretary($application, 'complemented');
        PanelNotifier::applicationComplemented($application);
    }

    public function submitted(MembershipApplication $application): void
    {
        $this->notify($application, 'received');
        $this->notifySecretary($application, 'new');
        PanelNotifier::newApplication($application);
    }

    private function accountFor(MembershipApplication $application): User
    {
        $user = User::where('email', $application->email)->first();

        if ($user) {
            return $user;
        }

        // A senha já vem com hash do pedido; o cast "hashed" reconhece e não refaz o hash.
        $user = new User([
            'name' => $application->name,
            'email' => $application->email,
            'password' => $application->password,
            'role' => UserRole::Associado,
            'is_active' => true,
        ]);
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    private function assertTransition(MembershipApplication $application, ApplicationStatus $to): void
    {
        if (! $application->status->canBecome($to)) {
            throw new DomainException("Este pedido já está \"{$application->status->getLabel()}\" e não pode mudar para \"{$to->getLabel()}\".");
        }
    }

    private function notify(MembershipApplication $application, string $type): void
    {
        try {
            Mail::to($application->email, $application->name)->send(new MembershipUpdate($application, $type));
            $application->forceFill(['notified_at' => now(), 'notification_error' => null])->saveQuietly();
        } catch (Throwable $e) {
            Log::warning("Filiação #{$application->id}: e-mail \"{$type}\" não enviado: {$e->getMessage()}");
            $application->forceFill(['notification_error' => mb_substr($e->getMessage(), 0, 1000)])->saveQuietly();
        }
    }

    private function notifySecretary(MembershipApplication $application, string $type): void
    {
        $to = config('site.membership_email');

        if (blank($to)) {
            return;
        }

        try {
            Mail::to($to)->send(new MembershipUpdate($application, $type, forSecretary: true));
        } catch (Throwable $e) {
            Log::warning("Filiação #{$application->id}: aviso à secretaria não enviado: {$e->getMessage()}");
        }
    }
}
