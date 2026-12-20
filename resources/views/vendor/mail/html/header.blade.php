@props(['url'])
{{-- Marca horizontal completa (versão branca do kit) à esquerda, alinhada ao cartão, na largura do conteúdo.
     PNG, não SVG: o Gmail e outros programas de e-mail não mostram SVG. --}}
<tr>
<td class="header">
<table class="header-inner" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="left">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ asset('images/brand/email/aorern-email-cabecalho.png') }}" width="241" height="58" alt="AORE/RN · Associação dos Oficiais da Reserva do Exército · Rio Grande do Norte" class="brand-logo">
</a>
</td>
</tr>
</table>
</td>
</tr>
