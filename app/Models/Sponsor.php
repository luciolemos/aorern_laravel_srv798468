<?php

namespace App\Models;

use App\Models\Concerns\RecordsActivity;
use App\Models\Concerns\DeletesReplacedUploads;
use App\Models\Concerns\OptimizesUploads;
use App\Support\SponsorLogo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/** Patrocinador/apoiador exibido no site. */
class Sponsor extends Model
{
    use DeletesReplacedUploads, OptimizesUploads, RecordsActivity;

    protected $guarded = ['id'];

    /** @var array<string, mixed> */
    protected $attributes = ['logo_dark' => false];

    /** @var list<string> */
    protected array $uploadColumns = ['logo', 'banner'];

    /** @var array<string, array{0:int,1:?int,2:bool}> */
    protected array $uploadSizes = ['banner' => [1600, null, false]];

    protected static function booted(): void
    {
        // A logo não passa pelo otimizador comum: é nivelada (fundo sólido removido, recorte e moldura padrão).
        static::saving(function (Sponsor $sponsor): void {
            if (filled($sponsor->logo) && $sponsor->isDirty('logo')) {
                $sponsor->logo = SponsorLogo::normalize($sponsor->logo);
            }
        });
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'logo_dark' => 'boolean'];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function logoUrl(): string
    {
        return Storage::disk('site')->url($this->logo);
    }

    public function bannerUrl(): ?string
    {
        return filled($this->banner) ? Storage::disk('site')->url($this->banner) : null;
    }

    /** Texto usado quando o patrocinador não tem mensagem própria; {nome} vira o nome dele. */
    public const WHATSAPP_MESSAGE = 'Olá! Encontrei {nome} no site da AORE/RN e gostaria de mais informações.';

    public function whatsappMessage(): string
    {
        $message = trim((string) $this->whatsapp_message);

        return str_replace('{nome}', (string) $this->name, $message !== '' ? $message : static::WHATSAPP_MESSAGE);
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $this->whatsapp);

        return $digits
            ? 'https://wa.me/'.(strlen($digits) <= 11 ? '55'.$digits : $digits).'?text='.rawurlencode($this->whatsappMessage())
            : null;
    }

    public function instagramUrl(): ?string
    {
        return static::profileUrl($this->instagram, 'https://www.instagram.com/');
    }

    /**
     * Botões de contato do patrocinador no site, na ordem de exibição, só os preenchidos.
     *
     * @return list<array{key: string, label: string, url: string, icon: string, copy?: string, copied?: string}>
     */
    public function links(): array
    {
        $phone = preg_replace('/\D/', '', (string) $this->phone);

        return array_values(array_filter([
            ['key' => 'website', 'label' => 'Site', 'url' => static::webUrl($this->website), 'icon' => 'heroicon-o-globe-alt'],
            ['key' => 'instagram', 'label' => 'Instagram', 'url' => $this->instagramUrl(), 'icon' => 'rede-instagram'],
            ['key' => 'facebook', 'label' => 'Facebook', 'url' => static::profileUrl($this->facebook, 'https://www.facebook.com/'), 'icon' => 'rede-facebook'],
            ['key' => 'whatsapp', 'label' => 'WhatsApp', 'url' => $this->whatsappUrl(), 'icon' => 'rede-whatsapp'],
            ['key' => 'tiktok', 'label' => 'TikTok', 'url' => static::profileUrl($this->tiktok, 'https://www.tiktok.com/@'), 'icon' => 'rede-tiktok'],
            ['key' => 'youtube', 'label' => 'YouTube', 'url' => static::profileUrl($this->youtube, 'https://www.youtube.com/@'), 'icon' => 'rede-youtube'],
            ['key' => 'linkedin', 'label' => 'LinkedIn', 'url' => static::webUrl($this->linkedin), 'icon' => 'rede-linkedin'],
            // Telefone e e-mail mostram o número/endereço e o copiam ao clicar: no computador, tel: e mailto:
            // muitas vezes não abrem nada (quem usa e-mail pelo navegador não tem programa de e-mail).
            ['key' => 'phone', 'label' => static::formatPhone($phone), 'url' => $phone !== '' ? 'tel:+'.(strlen($phone) <= 11 ? '55'.$phone : $phone) : null, 'icon' => 'heroicon-o-phone',
                'copy' => static::formatPhone($phone), 'copied' => 'Telefone copiado'],
            ['key' => 'email', 'label' => (string) $this->email, 'url' => $this->emailUrl(), 'icon' => 'heroicon-o-envelope',
                'copy' => (string) $this->email, 'copied' => 'E-mail copiado'],
        ], fn (array $link) => $link['url'] !== null));
    }

    /** Assunto que já vem escrito no e-mail, para o patrocinador saber de onde veio o contato. */
    public const EMAIL_SUBJECT = 'Contato pelo site da AORE/RN';

    public function emailUrl(): ?string
    {
        $email = trim((string) $this->email);

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? 'mailto:'.$email.'?subject='.rawurlencode(static::EMAIL_SUBJECT) : null;
    }

    /** Ex.: 84999990000 → (84) 99999-0000; 8432000000 → (84) 3200-0000. Outros formatos ficam como vieram. */
    protected static function formatPhone(string $digits): string
    {
        return match (strlen($digits)) {
            11 => sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 5), substr($digits, 7)),
            10 => sprintf('(%s) %s-%s', substr($digits, 0, 2), substr($digits, 2, 4), substr($digits, 6)),
            default => $digits,
        };
    }

    /** Endereço completo (só http/https: nada de javascript: e afins). */
    protected static function webUrl(?string $value): ?string
    {
        $value = trim((string) $value);

        return preg_match('~^https?://[^\s]+$~i', $value) ? $value : null;
    }

    /** Endereço completo ou só o perfil (@nome, nome): vira o endereço da rede. */
    protected static function profileUrl(?string $value, string $base): ?string
    {
        $value = trim((string) $value);

        if (static::webUrl($value) !== null) {
            return $value;
        }

        $handle = ltrim($value, '@');

        return preg_match('/^[A-Za-z0-9._-]{1,100}$/', $handle) ? $base.$handle : null;
    }
}
