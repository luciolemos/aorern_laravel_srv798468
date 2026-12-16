<x-layouts.site title="Página não encontrada">
    <section class="container-site flex flex-col items-center py-24 text-center">
        <p class="font-display text-7xl font-semibold text-olive-200">404</p>
        <h1 class="mt-4 text-3xl font-semibold text-olive-900 uppercase">Página não encontrada</h1>
        <p class="mt-3 max-w-md text-stone-600">O endereço pode ter mudado ou a página não existe mais.</p>
        <div class="mt-8 flex gap-3">
            <a href="{{ route('home') }}" class="btn-primary">Ir para o início</a>
            <a href="{{ route('contact') }}" class="btn-outline">Fale conosco</a>
        </div>
    </section>
</x-layouts.site>
