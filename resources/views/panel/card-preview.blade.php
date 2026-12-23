<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Carteirinha · {{ config('site.short_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- Aberta dentro do modal do painel: fundo transparente, só o cartão e o botão de virar. --}}
<body class="!bg-transparent px-6 pt-2 pb-4">
    <main class="flex flex-col items-center">
        @include('site.member._card-visual', ['s' => $s, 'code' => $code, 'issuedAt' => $issuedAt, 'validUntil' => $validUntil, 'qrUrl' => $qrUrl, 'photoUrl' => $photoUrl])

        <button type="button" data-card-flip class="btn-outline mt-4">@svg('heroicon-o-arrow-path', 'size-4') Virar</button>
    </main>
</body>
</html>
