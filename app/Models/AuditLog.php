<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use LogicException;

/**
 * Histórico de atividades administrativas. Grave com AuditLog::record() (ou deixe o
 * RecordsActivity dos modelos gravar sozinho); as linhas não são editadas nem apagadas
 * pela aplicação. Os administradores consultam em Administração → Histórico de atividades.
 */
class AuditLog extends Model
{
    public const UPDATED_AT = null;

    /**
     * Grupos do filtro, na ordem do menu do painel: rótulo e prefixos (terminados em ponto) ou ações exatas.
     *
     * @var array<string, array{label: string, actions: list<string>}>
     */
    public const CATEGORIES = [
        'entradas' => ['label' => 'Entradas no painel', 'actions' => ['login.', 'logout']],
        'associados' => ['label' => 'Associados, filiações, carteirinhas e anuidades', 'actions' => ['member.', 'membership_application.', 'digital_card.', 'annual_fee_payment.', 'report.']],
        'diretoria' => ['label' => 'Diretoria', 'actions' => ['board_term.', 'board_position.', 'board_membership.']],
        'noticias' => ['label' => 'Notícias', 'actions' => ['post.', 'post_category.']],
        'memoria' => ['label' => 'Memória e Estatuto', 'actions' => ['gallery_album.', 'gallery_photo.', 'npor_class.', 'song.', 'document.', 'document_folder.', 'statute_version.']],
        'site' => ['label' => 'Site e contato', 'actions' => ['contact_message.', 'useful_link.', 'link_group.', 'sponsor.']],
        'contas' => ['label' => 'Usuários e perfis', 'actions' => ['user.']],
    ];

    /** Aparecem em destaque: tentativas recusadas e exclusões de cadastro. */
    public const ALERT_ACTIONS = ['login.failed', 'member.deleted', 'user.deleted', 'user.two_factor_reset', 'membership_application.deleted'];

    /** Nome de cada tipo de registro, para montar "Alterou notícia", "Excluiu foto da galeria"... */
    public const SUBJECTS = [
        'member' => 'associado',
        'membership_application' => 'filiação',
        'digital_card' => 'carteirinha',
        'annual_fee_payment' => 'pagamento de anuidade',
        'board_term' => 'mandato',
        'board_position' => 'cargo da diretoria',
        'board_membership' => 'integrante da diretoria',
        'post' => 'notícia',
        'post_category' => 'categoria de notícia',
        'gallery_album' => 'álbum da galeria',
        'gallery_photo' => 'foto da galeria',
        'document' => 'documento',
        'document_folder' => 'pasta de documentos',
        'npor_class' => 'turma do NPOR',
        'song' => 'hino ou canção',
        'sponsor' => 'patrocinador',
        'useful_link' => 'link útil',
        'link_group' => 'grupo de links',
        'contact_message' => 'mensagem do site',
        'user' => 'usuário',
        'statute_version' => 'versão do Estatuto',
    ];

    /** Ações com texto próprio; as demais saem de verbo + tipo ("Alterou associado"). */
    private const LABELS = [
        'login.success' => 'Entrou no painel',
        'login.failed' => 'Tentativa de entrada recusada',
        'logout' => 'Saiu do painel',
        'member.viewed' => 'Abriu a ficha do associado',
        'member.registration_refreshed' => 'Refez a matrícula do associado',
        'member.access_created' => 'Criou o acesso do associado ao site',
        'membership_application.viewed' => 'Abriu o pedido de filiação',
        'membership_application.approved' => 'Aprovou a filiação',
        'membership_application.rejected' => 'Recusou a filiação',
        'membership_application.complement_requested' => 'Pediu complemento da filiação',
        'digital_card.issued' => 'Emitiu carteirinha',
        'digital_card.revoked' => 'Revogou carteirinha',
        'annual_fee_payment.confirmed' => 'Confirmou pagamento de anuidade',
        'annual_fee_payment.refused' => 'Recusou comprovante de anuidade',
        'post.published' => 'Publicou notícia',
        'post.unpublished' => 'Tirou notícia do ar',
        'post.submitted' => 'Enviou notícia para revisão',
        'post.returned' => 'Devolveu notícia ao autor',
        'user.password_changed' => 'Trocou a senha do usuário',
        'user.two_factor_reset' => 'Zerou a verificação em duas etapas do usuário',
        'user.role_changed' => 'Mudou o perfil do usuário',
        'contact_message.replied' => 'Respondeu a mensagem do site',
        'statute_version.published' => 'Publicou versão do Estatuto',
        'report.assembly_printed' => 'Imprimiu a lista para assembleia',
        'report.assembly_exported' => 'Baixou a planilha da lista para assembleia',
        'report.incomplete_exported' => 'Baixou a planilha de cadastro incompleto',
        'report.birthdays_printed' => 'Imprimiu a lista de aniversariantes',
        'report.applications_exported' => 'Baixou a planilha do relatório de filiações',
        'report.roster_printed' => 'Imprimiu a lista nominal de associados',
        'report.roster_exported' => 'Baixou a planilha da lista nominal de associados',
    ];

    private const VERBS = ['created' => 'Criou', 'updated' => 'Alterou', 'deleted' => 'Excluiu', 'viewed' => 'Abriu'];

    /** Nome dos campos, para mostrar o que mudou. */
    public const FIELDS = [
        'name' => 'nome', 'title' => 'título', 'status' => 'situação', 'is_published' => 'publicado', 'is_active' => 'ativo',
        'role' => 'perfil', 'category' => 'categoria', 'registration' => 'matrícula', 'war_name' => 'nome de guerra',
        'cpf' => 'CPF', 'rg' => 'RG', 'cam' => 'CAM', 'birth_date' => 'nascimento', 'email' => 'e-mail', 'phone' => 'telefone',
        'birth_city' => 'cidade de nascimento', 'birth_state' => 'UF de nascimento', 'postal_code' => 'CEP', 'street' => 'logradouro', 'address_number' => 'número do endereço', 'address_complement' => 'complemento', 'district' => 'bairro', 'city' => 'cidade', 'state' => 'UF', 'mother_name' => 'nome da mãe', 'father_name' => 'nome do pai', 'photo' => 'foto',
        'npor_year' => 'ano do NPOR', 'npor_class' => 'turma', 'military_number' => 'número de aluno', 'rank' => 'posto',
        'branch' => 'arma', 'military_situation' => 'situação militar', 'share_with_members' => 'visível para associados', 'memorial_consent' => 'carômetro in memoriam', 'status_since' => 'na situação desde',
        'amount' => 'valor', 'paid_on' => 'data do pagamento', 'method' => 'forma de pagamento', 'receipt' => 'comprovante', 'review_note' => 'motivo', 'member_id' => 'associado', 'sent_by_member' => 'enviado pelo associado', 'accountability' => 'pasta de prestação de contas',
        'joined_on' => 'data de filiação', 'notes' => 'observações', 'admin_notes' => 'notas internas', 'documents' => 'documentos',
        'password' => 'senha', 'app_authentication_secret' => 'verificação em duas etapas', 'avatar' => 'foto da conta',
        'post_category_id' => 'categoria', 'excerpt' => 'resumo', 'body' => 'texto', 'cover' => 'capa', 'review_note' => 'nota de revisão',
        'is_featured' => 'destaque', 'published_at' => 'data de publicação', 'description' => 'descrição', 'color' => 'cor',
        'event_date' => 'data do evento', 'image' => 'imagem', 'caption' => 'legenda', 'type' => 'tipo', 'summary' => 'resumo',
        'file' => 'arquivo', 'external_url' => 'link', 'published_on' => 'data do documento', 'starts_on' => 'início',
        'ends_on' => 'fim', 'group' => 'grupo', 'seats' => 'vagas', 'board_position_id' => 'cargo', 'member_id' => 'associado',
        'panel_role' => 'acesso ao painel', 'year' => 'ano', 'gallery_album_id' => 'álbum', 'logo' => 'logotipo', 'logo_dark' => 'fundo da logo', 'banner' => 'banner',
        'whatsapp' => 'WhatsApp', 'whatsapp_message' => 'mensagem do WhatsApp', 'website' => 'site', 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'linkedin' => 'LinkedIn', 'tiktok' => 'TikTok', 'youtube' => 'YouTube', 'valid_until' => 'validade',
        'revoked_at' => 'revogada em', 'revoke_reason' => 'motivo da revogação', 'read_at' => 'lida', 'user_id' => 'conta',
        'reply_body' => 'resposta', 'replied_at' => 'respondida em', 'replied_by' => 'respondida por',
        'url' => 'endereço', 'link_group_id' => 'grupo',
        'lyrics' => 'letra', 'lyrics_by' => 'autor da letra', 'music_by' => 'autor da música', 'audio' => 'áudio', 'audio_credit' => 'crédito da gravação', 'video_url' => 'vídeo', 'source' => 'fonte', 'sort' => 'ordem',
        'document_folder_id' => 'pasta', 'visibility' => 'visibilidade',
        'approved_on' => 'aprovação', 'registered_on' => 'registro', 'registry' => 'cartório', 'document_id' => 'PDF registrado', 'change_summary' => 'o que mudou',
    ];

    protected static function booted(): void
    {
        static::updating(fn (): never => throw new LogicException('O histórico de atividades não é editado.'));
        static::deleting(fn (): never => throw new LogicException('O histórico de atividades não é apagado.'));
    }

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'subject_label', 'details', 'ip_address', 'user_agent'];

    protected function casts(): array
    {
        return ['details' => 'array', 'created_at' => 'datetime'];
    }

    /**
     * @param  array<string, mixed>  $details
     */
    public static function record(string $action, ?Model $subject = null, array $details = [], ?User $user = null, ?string $subjectLabel = null): self
    {
        $request = request();

        if ($subject && $subjectLabel === null && method_exists($subject, 'activitySubjectLabel')) {
            $subjectLabel = $subject->activitySubjectLabel();
        }

        return self::create([
            'user_id' => $user?->id ?? Auth::id(),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'subject_label' => $subjectLabel ? Str::limit($subjectLabel, 197) : null,
            'details' => $details ?: null,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function label(): string
    {
        if (isset(self::LABELS[$this->action])) {
            return self::LABELS[$this->action];
        }

        [$subject, $event] = array_pad(explode('.', $this->action, 2), 2, '');

        return isset(self::VERBS[$event], self::SUBJECTS[$subject])
            ? self::VERBS[$event].' '.self::SUBJECTS[$subject]
            : $this->action;
    }

    public function isAlert(): bool
    {
        return in_array($this->action, self::ALERT_ACTIONS, true);
    }

    /**
     * O que mudou, em texto: "situação: Pendente → Aprovada", "CPF" (sem valor, por ser dado pessoal).
     *
     * @return list<string>
     */
    public function changeLines(): array
    {
        $lines = [];

        foreach ($this->details['changes'] ?? [] as $field => $change) {
            $name = self::FIELDS[$field] ?? $field;
            $lines[] = is_array($change)
                ? $name.': '.($change['from'] ?? '—').' → '.($change['to'] ?? '—')
                : $name;
        }

        foreach (array_diff_key($this->details ?? [], ['changes' => true]) as $key => $value) {
            $lines[] = match ($key) {
                'email' => 'e-mail informado: '.$value,
                'reason' => 'motivo: '.$value,
                default => $key.': '.(is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE)),
            };
        }

        return $lines;
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeInCategory(Builder $query, string $category): void
    {
        $actions = self::CATEGORIES[$category]['actions'] ?? null;

        if ($actions === null) {
            return;
        }

        $query->where(function ($query) use ($actions): void {
            foreach ($actions as $action) {
                str_ends_with($action, '.')
                    ? $query->orWhere('action', 'like', $action.'%')
                    : $query->orWhere('action', $action);
            }
        });
    }

    /** Aparelho em linguagem simples ("Chrome no Android"). */
    public function device(): ?string
    {
        $agent = (string) $this->user_agent;

        if ($agent === '') {
            return null;
        }

        if (str_contains($agent, 'Symfony') || str_starts_with($agent, 'curl')) {
            return 'Servidor (linha de comando)';
        }

        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'OPR/') => 'Opera',
            str_contains($agent, 'SamsungBrowser') => 'Samsung Internet',
            str_contains($agent, 'Firefox/'), str_contains($agent, 'FxiOS') => 'Firefox',
            str_contains($agent, 'Chrome/'), str_contains($agent, 'CriOS') => 'Chrome',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'Navegador',
        };

        $system = match (true) {
            str_contains($agent, 'iPhone') => 'iPhone',
            str_contains($agent, 'iPad') => 'iPad',
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Mac OS') => 'Mac',
            str_contains($agent, 'CrOS') => 'Chromebook',
            str_contains($agent, 'Linux') => 'Linux',
            default => null,
        };

        return $system ? "{$browser} no {$system}" : $browser;
    }
}
