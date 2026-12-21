<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** Link da página "Links úteis", cadastrado no painel. */
class UsefulLink extends Model
{
    use RecordsActivity;

    protected $guarded = ['id'];

    /** Endereço completo (https://...) ou página do próprio site (/...). */
    public const URL_PATTERN = '~^(https?://[^\s]+|/[^\s]*)$~i';

    protected static function booted(): void
    {
        // Link novo entra no fim da lista (a ordem é a da tabela do painel).
        static::creating(function (UsefulLink $link): void {
            $link->sort ??= (int) static::max('sort') + 1;
        });
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(LinkGroup::class, 'link_group_id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function isExternal(): bool
    {
        return Str::startsWith($this->url, ['http://', 'https://']);
    }

    public function href(): string
    {
        return $this->isExternal() ? $this->url : url($this->url);
    }

    /** O que aparece ao lado do link: o domínio (sem "www."), para o visitante ver para onde vai. */
    public function domain(): string
    {
        $host = (string) parse_url($this->href(), PHP_URL_HOST);
        $host = preg_replace('/^www\./i', '', $host);

        // Perfil de rede social: mostra o @perfil, mais útil que só "instagram.com".
        if (in_array($host, ['instagram.com', 'facebook.com', 'tiktok.com', 'x.com', 'twitter.com'], true)) {
            $handle = trim((string) parse_url($this->href(), PHP_URL_PATH), '/');

            return $handle !== '' && ! str_contains($handle, '/') ? '@'.ltrim($handle, '@').' · '.$host : $host;
        }

        // Mais o primeiro trecho do caminho, para distinguir páginas do mesmo site (gov.br/defesa).
        $segment = explode('/', trim((string) parse_url($this->href(), PHP_URL_PATH), '/'))[0];

        return $segment !== '' ? $host.'/'.$segment : $host;
    }

    /**
     * Grupos com os links visíveis no site, na ordem do painel (grupos vazios ficam de fora).
     *
     * @return Collection<int, LinkGroup>
     */
    public static function grouped(): Collection
    {
        return LinkGroup::query()
            ->with(['links' => fn ($q) => $q->active()->orderBy('sort')->orderBy('title')])
            ->orderBy('sort')->orderBy('name')
            ->get()
            ->filter(fn (LinkGroup $group) => $group->links->isNotEmpty())
            ->values();
    }
}
