<?php

namespace App\Filament\Support;

use App\Models\User;
use Filament\AvatarProviders\Contracts\AvatarProvider;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

/**
 * Avatar com as iniciais, gerado aqui mesmo (SVG em data: URL).
 *
 * O padrão do Filament usa o serviço externo ui-avatars.com: a CSP do painel bloqueia
 * (avatar quebrado) e ele receberia o nome de quem usa o painel.
 */
class InitialsAvatarProvider implements AvatarProvider
{
    public function get(Model $record): string
    {
        $initials = $record instanceof User
            ? $record->initials()
            : (mb_strtoupper(mb_substr((string) Filament::getNameForDefaultAvatar($record), 0, 1)) ?: '?');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64">'
            .'<rect width="64" height="64" fill="#1d4ed8"/>'
            .'<text x="50%" y="50%" dy=".35em" text-anchor="middle" font-family="Arial, sans-serif" font-size="26" font-weight="600" fill="#fff">'
            .e($initials)
            .'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
