{{-- Botão "olhinho" de um campo de senha: mostra ou esconde o que foi digitado. --}}
@props(['for'])
<button type="button" data-reveal="{{ $for }}" aria-controls="{{ $for }}" aria-pressed="false" aria-label="Mostrar senha" title="Mostrar senha"
    class="password-toggle absolute inset-y-0 right-0 flex w-11 items-center justify-center text-stone-500 transition hover:text-olive-800 focus-visible:text-olive-800 focus-visible:outline-none">
    @svg('heroicon-o-eye', 'size-5', ['data-icon-show' => true])
    @svg('heroicon-o-eye-slash', 'size-5 hidden', ['data-icon-hide' => true])
</button>
