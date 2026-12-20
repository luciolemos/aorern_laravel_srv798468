@props(['preheader' => null])
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<title>{{ config('app.name') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<style>
/* Fontes da identidade visual (servidas pelo próprio site). */
@font-face { font-family: 'Saira Stencil One'; font-weight: 400; src: url('{{ asset('fonts/email/saira-stencil-one-latin-400-normal.woff2') }}') format('woff2'); }
@font-face { font-family: 'Saira Condensed'; font-weight: 600; src: url('{{ asset('fonts/email/saira-condensed-latin-600-normal.woff2') }}') format('woff2'); }
@font-face { font-family: 'Saira Condensed'; font-weight: 700; src: url('{{ asset('fonts/email/saira-condensed-latin-700-normal.woff2') }}') format('woff2'); }
@font-face { font-family: 'Saira'; font-weight: 100 900; src: url('{{ asset('fonts/email/saira-latin-wght-normal.woff2') }}') format('woff2'); }
@font-face { font-family: 'Share Tech Mono'; font-weight: 400; src: url('{{ asset('fonts/email/share-tech-mono-latin-400-normal.woff2') }}') format('woff2'); }

/* Impressão: o navegador descarta as cores de fundo e o botão virava texto branco sobre branco.
   No papel, ele sai como contorno, com o texto na cor da borda. */
@media print {
.button {
background-color: transparent !important;
border: 2px solid #435325 !important;
color: #435325 !important;
padding: 8px 20px !important;
}
}

@media only screen and (max-width: 600px) {
.inner-body {
width: 100% !important;
}

.footer,
.header-inner {
width: 100% !important;
}

.header-inner td {
padding: 0 16px !important;
}
}

@media only screen and (max-width: 500px) {
.button {
width: 100% !important;
}
}
</style>
{!! $head ?? '' !!}
</head>
<body>
@if (filled($preheader))
{{-- Prévia na lista de e-mails: texto invisível no começo do corpo. Os espaços depois dele
     impedem que o programa complete a prévia com o resto do e-mail (o texto do logo). --}}
<div class="preheader" style="display: none; max-height: 0; max-width: 0; opacity: 0; overflow: hidden; mso-hide: all; font-size: 1px; line-height: 1px; color: #f8f6ef;">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/u', ' ', trim(strip_tags($preheader))), 150) }}{!! str_repeat('&#847;&zwnj;&nbsp;', 60) !!}</div>
@endif

<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="center">
<table class="content" width="100%" cellpadding="0" cellspacing="0" role="presentation">
{!! $header ?? '' !!}

<!-- Email Body -->
<tr>
<td class="body" width="100%" cellpadding="0" cellspacing="0" style="border: hidden !important;">
<table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<!-- Body content -->
<tr>
<td class="content-cell">
{!! Illuminate\Mail\Markdown::parse($slot) !!}

{!! $subcopy ?? '' !!}
</td>
</tr>
</table>
</td>
</tr>

{!! $footer ?? '' !!}
</table>
</td>
</tr>
</table>
</body>
</html>
