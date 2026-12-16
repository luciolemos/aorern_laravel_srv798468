<x-layouts.site title="Área do associado">
    <section class="container-site flex justify-center py-16">
        <div class="w-full max-w-md">
            <div class="text-center">
                <img src="{{ asset('images/brand/medalhao-800.webp') }}" alt="" class="mx-auto size-24">
                <h1 class="mt-4 text-3xl font-semibold text-olive-900 uppercase">Área do associado</h1>
                <p class="mt-2 text-sm text-stone-600">Entre com o e-mail e a senha do seu pedido de filiação.</p>
            </div>
            <form method="post" action="{{ route('login.store') }}" class="card mt-8 grid gap-5 p-6 sm:p-8">
                @csrf
                <x-field name="email" label="E-mail" type="email" required autocomplete="email" autofocus />
                <x-field name="password" label="Senha" type="password" required autocomplete="current-password" />
                <label class="flex items-center gap-2 text-sm text-stone-600"><input type="checkbox" name="remember" value="1" class="size-4 rounded border-stone-300 text-olive-600"> Manter conectado</label>
                <button class="btn-primary py-3">Entrar</button>
            </form>
            <div class="mt-6 grid gap-2 text-center text-sm text-stone-600">
                <p>Ainda não é associado? <a class="font-semibold text-olive-700 hover:underline" href="{{ route('membership.create') }}">Solicite sua filiação</a></p>
                <p>Pedido em análise? <a class="font-semibold text-olive-700 hover:underline" href="{{ route('membership.status') }}">Acompanhe aqui</a></p>
                <p>Esqueceu a senha? <a class="font-semibold text-olive-700 hover:underline" href="{{ route('contact') }}">Fale com a secretaria</a></p>
                <p class="mt-4 border-t border-stone-200 pt-4 text-xs">Diretoria e equipe: <a class="font-semibold text-olive-700 hover:underline" href="{{ url('/painel') }}">entrar no painel</a></p>
            </div>
        </div>
    </section>
</x-layouts.site>
