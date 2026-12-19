<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Enums\PostStatus;
use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\OptimizesUploads;
use App\Support\PanelNotifier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Notícia. Operador escreve e envia para revisão; gerente/admin publica ou devolve.
 * Aparece no site quando publicada e com data de publicação já alcançada.
 */
class Post extends Model
{
    use DeletesReplacedUploads, OptimizesUploads, RecordsActivity;

    protected $guarded = ['id'];

    /** @var list<string> */
    protected array $uploadColumns = ['cover'];

    /** @var array<string, array{0:int,1:?int,2:bool}> */
    protected array $uploadSizes = ['cover' => [1600, null, false]];

    protected function casts(): array
    {
        return [
            'status' => PostStatus::class,
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $post) {
            // Texto colado de fora pode trazer <h1>: a página já tem o título como h1, então vira subtítulo (h2).
            if ($post->isDirty('body') && $post->body) {
                $post->body = preg_replace('/<(\/?)h1\b/i', '<$1h2', $post->body);
            }

            if ($post->status === PostStatus::Published && $post->published_at === null) {
                $post->published_at = now();
            }
        });

        // Sininho do painel: revisão para a diretoria; publicada/devolvida para o autor.
        static::saved(function (self $post) {
            if ($post->wasChanged('status') || ($post->wasRecentlyCreated && $post->status !== PostStatus::Draft)) {
                PanelNotifier::postStatusChanged($post);
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PostCategory::class, 'post_category_id');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', PostStatus::Published)->where('published_at', '<=', now());
    }

    public function coverUrl(): ?string
    {
        return filled($this->cover) ? Storage::disk('site')->url($this->cover) : null;
    }

    public function summary(int $limit = 180): string
    {
        // Tags viram espaço, para os parágrafos não grudarem ("atividade.Programação").
        $text = Str::squish(html_entity_decode(strip_tags(preg_replace('/<[^>]+>/', ' $0', $this->body))));

        return $this->excerpt ?: Str::limit($text, $limit);
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(count(preg_split('/\s+/u', trim(strip_tags($this->body)))) / 200));
    }

    /** Histórico: publicar, tirar do ar, enviar para revisão e devolver têm nome próprio. */
    protected function activityAction(string $event, array $changes): string
    {
        if ($event === 'updated' && isset($changes['status'])) {
            return match (true) {
                $this->status === PostStatus::Published => 'post.published',
                $this->getOriginal('status') === PostStatus::Published => 'post.unpublished',
                $this->status === PostStatus::InReview => 'post.submitted',
                $this->status === PostStatus::Rejected => 'post.returned',
                default => 'post.updated',
            };
        }

        return 'post.'.$event;
    }
}
