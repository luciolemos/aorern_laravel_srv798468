<x-layouts.site title="Área do associado">
    {{-- Mesma aparência do login do painel: fundo topográfico escuro e cartão com cantoneiras, como os demais cartões do site --}}
    <section class="relative -mb-20 overflow-hidden bg-olive-950">
        <div class="bg-topo pointer-events-none absolute inset-0"></div>
        <div class="bg-tactical-grid pointer-events-none absolute inset-0"></div>

        <div class="container-site relative flex justify-center py-20">
            <div class="w-full max-w-md">
                <div class="card px-6 py-10 shadow-2xl sm:px-10">
                    <div class="text-center">
                        <p class="font-stencil text-3xl leading-none tracking-wider text-olive-950">AORE/RN</p>
                        <p class="mt-1 font-mono text-[0.62rem] tracking-[0.25em] text-olive-500 uppercase">Área do associado</p>
                        <h1 class="stencil mt-5 text-2xl text-olive-950">Entrar</h1>
                        <p class="mt-2 text-sm text-stone-600">Use o e-mail e a senha do seu pedido de filiação.</p>
                    </div>

                    <form method="post" action="{{ route('login.store') }}" class="mt-8 grid gap-5">
                        @csrf
                        <x-field name="email" label="E-mail" type="email" required autocomplete="email" autofocus />
                        <x-field name="password" label="Senha" type="password" required autocomplete="current-password" />
                        <label class="flex items-center gap-2 font-display text-sm font-semibold tracking-[0.08em] text-olive-950 uppercase">
                            <input type="checkbox" name="remember" value="1" class="size-4 rounded-sm border-stone-300 text-olive-600"> Manter conectado
                        </label>
                        <button class="btn-primary py-3">Entrar</button>
                    </form>
                </div>

                <div class="mt-6 grid gap-2 text-center text-sm text-sand-200">
                    <p>Ainda não é associado? <a class="font-semibold text-gold-400 hover:underline" href="{{ route('membership.create') }}">Solicite sua filiação</a></p>
                    <p>Pedido em análise? <a class="font-semibold text-gold-400 hover:underline" href="{{ route('membership.status') }}">Acompanhe aqui</a></p>
                    <p>Esqueceu a senha? <a class="font-semibold text-gold-400 hover:underline" href="{{ route('contact') }}">Fale com a secretaria</a></p>
                    <p class="mt-4 border-t border-white/10 pt-4 font-mono text-xs tracking-wider text-sand-300 uppercase">Diretoria e equipe: <a class="text-gold-400 hover:underline" href="{{ url('/painel') }}">entrar no painel</a></p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
