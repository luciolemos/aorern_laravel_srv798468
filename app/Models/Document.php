<?php

namespace App\Models;

use App\Enums\DocumentVisibility;
use App\Enums\MemberStatus;
use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\RecordsActivity;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Documento institucional (estatuto, atas, ofícios, formulários, marca...), guardado numa pasta.
 *
 * O arquivo fica fora de public/ (disco "private", em documentos/) e é entregue pela rota
 * documents.file, que confere a visibilidade: público, só associados ativos ou só a equipe.
 * O documento pode ser só um link externo, sem arquivo.
 */
class Document extends Model
{
    use DeletesReplacedUploads, RecordsActivity;

    public const DISK = 'private';

    public const DIRECTORY = 'documentos';

    protected $guarded = ['id'];

    /** @var list<string> */
    protected array $uploadColumns = ['file'];

    protected function casts(): array
    {
        return [
            'visibility' => DocumentVisibility::class,
            'published_on' => 'date',
            'file_size' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Document $document): void {
            if ($document->isDirty('file')) {
                $disk = Storage::disk(self::DISK);
                $document->file_size = filled($document->file) && $disk->exists($document->file) ? $disk->size($document->file) : null;
            }
        });
    }

    /** Arquivos dos documentos ficam no disco privado (substitui o padrão do trait, que é public/uploads/). */
    protected static function deleteUpload(?string $path): void
    {
        if (filled($path) && str_starts_with($path, self::DIRECTORY.'/') && ! str_contains($path, '..')) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(DocumentFolder::class, 'document_folder_id');
    }

    public function scopeVisibleAs(Builder $query, DocumentVisibility $visibility): void
    {
        $query->where('visibility', $visibility);
    }

    /** Pastas, na ordem do painel, com os documentos daquela visibilidade (mais recentes primeiro). */
    public static function grouped(DocumentVisibility $visibility): Collection
    {
        return DocumentFolder::query()
            ->with(['documents' => fn ($q) => $q->visibleAs($visibility)
                ->orderByRaw('published_on is null')->orderByDesc('published_on')->orderBy('title')])
            ->orderBy('sort')->orderBy('name')
            ->get()
            ->filter(fn (DocumentFolder $folder) => $folder->documents->isNotEmpty())
            ->values();
    }

    /**
     * Documentos das pastas de prestação de contas que o associado ativo pode abrir (públicos e só associados),
     * os mais recentes primeiro: aparecem no card "Prestação de contas" da área do associado.
     */
    public static function accountability(int $limit = 6): Collection
    {
        return static::query()
            ->whereHas('folder', fn (Builder $q) => $q->where('accountability', true))
            ->whereIn('visibility', [DocumentVisibility::Public, DocumentVisibility::Members])
            ->orderByRaw('published_on is null')->orderByDesc('published_on')->orderBy('title')
            ->limit($limit)->get();
    }

    /** Quem pode abrir o arquivo: público todos; só associados, ativos e equipe; oculto, só a equipe. */
    public function isViewableBy(?User $user): bool
    {
        $staff = $user?->canAccessPanel(Filament::getPanel('admin')) ?? false;

        return match ($this->visibility) {
            DocumentVisibility::Public => true,
            DocumentVisibility::Members => $staff || $user?->member?->status === MemberStatus::Ativo,
            DocumentVisibility::Hidden => $staff,
        };
    }

    public function url(): ?string
    {
        if (filled($this->file)) {
            return route('documents.file', $this);
        }

        return $this->external_url ?: null;
    }

    public function isExternal(): bool
    {
        return blank($this->file) && filled($this->external_url);
    }

    public function extension(): ?string
    {
        return filled($this->file) ? strtoupper(pathinfo($this->file, PATHINFO_EXTENSION)) : null;
    }

    /** Nome do arquivo ao baixar: o identificador do documento, com a extensão original. */
    public function downloadName(): string
    {
        return $this->slug.'.'.strtolower((string) $this->extension());
    }

    /** Formato para o filtro do site: PDF, Word, Imagem, Planilha ou Link. */
    public function format(): string
    {
        return match (strtolower((string) $this->extension())) {
            '' => 'Link',
            'pdf' => 'PDF',
            'doc', 'docx', 'odt' => 'Word',
            'xls', 'xlsx', 'ods', 'csv' => 'Planilha',
            'png', 'jpg', 'jpeg', 'webp', 'svg', 'gif' => 'Imagem',
            default => strtoupper((string) $this->extension()),
        };
    }

    public function icon(): string
    {
        return match ($this->format()) {
            'Link' => 'heroicon-o-link',
            'Imagem' => 'heroicon-o-photo',
            'Planilha' => 'heroicon-o-table-cells',
            default => 'heroicon-o-document-text',
        };
    }

    /** Tamanho em português: "820 KB", "2,4 MB". */
    public function humanSize(): ?string
    {
        if ($this->file_size === null) {
            return null;
        }

        if ($this->file_size < 1024 * 1024) {
            return max(1, (int) round($this->file_size / 1024)).' KB';
        }

        return number_format($this->file_size / 1024 / 1024, 1, ',', '.').' MB';
    }
}
