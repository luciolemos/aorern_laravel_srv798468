<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

/**
 * "Meu perfil e segurança": o perfil padrão do Filament + foto do usuário.
 */
class EditProfile extends BaseEditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('avatar')
                    ->label('Foto')
                    ->helperText('Quadrada, JPG, PNG ou WebP, até 1 MB. Sem foto, aparecem as suas iniciais.')
                    ->image()
                    ->avatar()
                    ->disk('site')
                    ->directory('uploads/avatars')
                    ->visibility('public')
                    ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
                    ->maxSize(1024)
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions(['1:1'])
                    ->imageResizeMode('cover')
                    ->imageResizeTargetWidth('256')
                    ->imageResizeTargetHeight('256'),
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                $this->getCurrentPasswordFormComponent(),
            ]);
    }
}
