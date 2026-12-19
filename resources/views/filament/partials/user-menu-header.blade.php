@php($user = filament()->auth()->user())

@if ($user instanceof \App\Models\User)
    <style>
        .nc-um { padding: .75rem .75rem .85rem; border-bottom: 1px solid var(--gray-100); margin-bottom: .25rem; }
        .dark .nc-um { border-color: rgb(255 255 255 / .08); }
        .nc-um-name { font-weight: 600; font-size: .875rem; color: var(--gray-950); line-height: 1.25; }
        .dark .nc-um-name { color: #fff; }
        .nc-um-email { font-size: .75rem; color: var(--gray-500); overflow-wrap: anywhere; }
        .nc-um-meta { display: flex; flex-wrap: wrap; gap: .25rem .5rem; margin-top: .35rem; font-size: .7rem; color: var(--gray-500); }
        .nc-um-last { min-width: 0; max-width: 100%; }
        .nc-um-ip { display: block; font-family: var(--aore-mono, ui-monospace, monospace); letter-spacing: .02em; overflow-wrap: anywhere; }
        .nc-um-badge { display: inline-flex; align-items: center; gap: .25rem; border-radius: 9999px; padding: .05rem .45rem; font-weight: 600; }
        .nc-um-ok { background: var(--success-50); color: var(--success-700); }
        .nc-um-warn { background: var(--warning-50); color: var(--warning-700); }
        .dark .nc-um-ok { background: rgb(34 197 94 / .12); color: var(--success-400); }
        .dark .nc-um-warn { background: rgb(234 179 8 / .12); color: var(--warning-400); }
    </style>

    <div class="nc-um">
        <div style="min-width: 0;">
            <div class="nc-um-name">{{ $user->name }}</div>
            <div class="nc-um-email">{{ $user->email }}</div>
            <div class="nc-um-meta">
                @if ($user->hasTwoFactorEnabled())
                    <span class="nc-um-badge nc-um-ok">2FA ativo</span>
                @else
                    <span class="nc-um-badge nc-um-warn">2FA pendente</span>
                @endif
                @if ($user->previous_login_at)
                    {{-- IPv6 completo (até 39 caracteres, sem espaço) estourava o menu: mostra só a parte da rede (4 primeiros blocos); o endereço inteiro fica no título. --}}
                    @php($ip = $user->previous_login_ip)
                    @php($ipShort = $ip && substr_count($ip, ':') > 4 ? implode(':', array_slice(explode(':', $ip), 0, 4)).':…' : $ip)
                    <span class="nc-um-last" title="{{ $ip ? 'IP: '.$ip.' · ' : '' }}Se não foi você, troque a senha em Meu perfil.">
                        Acesso anterior: {{ $user->previous_login_at->timezone('America/Fortaleza')->format('d/m H:i') }}
                        @if ($ip)
                            <span class="nc-um-ip">IP {{ $ipShort }}</span>
                        @endif
                    </span>
                @endif
            </div>
        </div>
    </div>
@endif
