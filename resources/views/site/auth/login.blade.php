<x-layouts.site title="Área do associado">
    {{-- Formulário direto sobre a carta topográfica, sem cartão (mesmo visual do login do painel). --}}
    <section class="relative -mb-20 overflow-hidden bg-olive-950">
        <div class="bg-topo pointer-events-none absolute inset-0"></div>
        <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>

        <div class="container-site relative flex justify-center py-20">
            <div class="w-full max-w-sm">
                <div class="text-center">
                    <p class="font-stencil text-4xl leading-none tracking-wider text-white">AORE/RN</p>
                    <p class="mt-2 font-mono text-[0.62rem] tracking-[0.25em] text-gold-300 uppercase">Área do associado</p>
                    <div class="mx-auto mt-6 flex items-center justify-center gap-3" aria-hidden="true">
                        <span class="h-px w-12 bg-gold-500/60"></span>
                        <span class="size-1.5 rotate-45 bg-gold-500"></span>
                        <span class="h-px w-12 bg-gold-500/60"></span>
                    </div>
                    <h1 class="stencil mt-6 text-3xl text-white">Entrar</h1>
                    <p class="mt-2 text-sm text-sand-300">Use o e-mail e a senha do seu pedido de filiação.</p>
                </div>

                <form method="post" action="{{ route('login.store') }}" class="form-on-dark mt-10 grid gap-5">
                    @csrf
                    <x-field name="email" label="E-mail" type="email" required autocomplete="email" autofocus />
                    <x-field name="password" label="Senha" type="password" required autocomplete="current-password" />
                    <label class="flex items-center gap-2 font-display text-sm font-semibold tracking-[0.08em] text-sand-200 uppercase">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded-sm border-sand-300/50 bg-olive-950 text-gold-500"> Manter conectado
                    </label>
                    <button class="btn-gold mt-2 py-3 text-base">Entrar</button>
                </form>

                <div class="mt-10 grid gap-2 border-t border-white/10 pt-6 text-center text-sm text-sand-200">
                    <p>Ainda não é associado? <a class="font-semibold text-gold-400 hover:underline" href="{{ route('membership.create') }}">Solicite sua filiação</a></p>
                    <p>Pedido em análise? <a class="font-semibold text-gold-400 hover:underline" href="{{ route('membership.status') }}">Acompanhe aqui</a></p>
                    <p>Esqueceu a senha? <a class="font-semibold text-gold-400 hover:underline" href="{{ route('contact') }}">Fale com a secretaria</a></p>
                    <p class="mt-4 font-mono text-xs tracking-wider text-sand-300 uppercase">Diretoria e equipe: <a class="text-gold-400 hover:underline" href="{{ url('/painel') }}">entrar no painel</a></p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
