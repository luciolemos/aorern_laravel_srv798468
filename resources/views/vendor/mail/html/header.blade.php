@props(['url'])
{{-- Marca nominal completa, sem o ícone (kit/01-marca-nominal/aorern-nome-completo-positivo.svg), à esquerda, alinhada ao cartão.
     PNG, não SVG: o Gmail e outros programas de e-mail não mostram SVG.
     As versões antigas, com o ícone (aorern-email-cabecalho*.png), ficam no servidor: e-mails já enviados ainda as usam. --}}
<tr>
<td class="header">
<table class="header-inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="left">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ asset('images/brand/email/aorern-email-cabecalho-nominal.png') }}" width="220" height="67" alt="AORE/RN · Associação dos Oficiais da Reserva do Exército · Rio Grande do Norte" class="brand-logo">
</a>
</td>
</tr>
</table>
</td>
</tr>
